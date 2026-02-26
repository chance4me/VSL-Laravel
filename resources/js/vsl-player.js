// VSL Player - Main Class
// Note: Session processing removed - will be implemented later
// Currently accepts userData directly or from localStorage
class VSLPlayer {
    constructor(userData = null) {
        this.userData = userData;
        this.scenes = [];
        this.currentScene = 0;
        this.currentScreen = 0;
        this.isPlaying = false;
        this.currentTime = 0;
        this.astrologyData = null;
        this.subtitleContent = null;
        
        this.audioController = null;
        this.subtitleRenderer = null;
        this.sceneManager = null;
        this.screenPreloader = null;
        this.backgroundMusic = null;
        this.chartImageRotator = null;
        
        this.timeIntervalRef = null;
        this.sceneStartTimeRef = 0;
        this.sceneStartTotalTimeRef = 0;
        this.lastSceneRef = -1;
        this.hasLoadedInitialDataRef = false;
        
        this.init();
    }

    async init() {
        const container = document.querySelector('.vsl-player-container');
        if (!container) {
            console.error('[VSLPlayer] Container not found');
            return;
        }

        // Get userData from localStorage if not provided
        if (!this.userData) {
            const storedUserData = localStorage.getItem('vsl_userData');
            if (storedUserData) {
                try {
                    this.userData = JSON.parse(storedUserData);
                } catch (e) {
                    console.error('[VSLPlayer] Failed to parse stored userData:', e);
                }
            }
        }

        this.audioController = new AudioController(this);
        this.subtitleRenderer = new SubtitleRenderer(this);
        this.sceneManager = new SceneManager(this);
        this.screenPreloader = new ScreenPreloader(this);
        this.backgroundMusic = new BackgroundMusic(this);
        this.chartImageRotator = new ChartImageRotator(this);
        this.chartImageRotator.init();

        await this.loadInitialData();
    }

    async ensureCurrentScreenAudio() {
        const scene = this.scenes[this.currentScene];
        const screen = scene?.screens?.[this.currentScreen];
        if (!scene || !screen) return;

        // Skip audio for noAudio screens (e.g., sales page)
        if (screen.subtitle?.noAudio) {
            console.log('[VSLPlayer] Screen has noAudio flag, skipping audio fetch:', screen.screenId);
            return;
        }

        // If already loaded, nothing to do
        if (screen.audioUrl && screen.subtitle?.startTime !== undefined) {
            console.log('[VSLPlayer] Current screen audio already loaded:', {
                sceneId: scene.id,
                screenId: screen.screenId,
                audioUrl: screen.audioUrl,
            });
            return;
        }

        // Get subtitle text (same strategy as ScreenPreloader)
        const subtitleText =
            screen.subtitle?.text ||
            this.subtitleContent?.[scene.id]?.screens?.find(s => s.screenId === screen.screenId)?.subtitle?.text;

        if (!subtitleText) {
            console.warn('[VSLPlayer] No subtitleText found for current screen. Cannot fetch audio.', {
                sceneId: scene.id,
                screenId: screen.screenId,
            });
            return;
        }

        console.log('[VSLPlayer] Loading audio for current screen:', {
            sceneId: scene.id,
            screenId: screen.screenId,
            subtitleTextLength: subtitleText.length,
        });

        // Fetch audio+timings for THIS screen (on-demand)
        await this.screenPreloader.preloadScreen(scene.id, screen.screenId, subtitleText);
    }

    async loadInitialData() {
        if (this.hasLoadedInitialDataRef || !this.userData) return;
        
        try {
            const requestBody = { userData: this.userData };
            
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log('📤 [VSL Player] REQUEST: /api/vsl/initial-data');
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log('Request Body:', JSON.stringify(requestBody, null, 2));
            console.log('User Data:', this.userData);
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            
            const response = await fetch('/api/vsl/initial-data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(requestBody),
            });

            console.log('📥 [VSL Player] RESPONSE: /api/vsl/initial-data');
            console.log('Status:', response.status, response.statusText);
            console.log('Headers:', Object.fromEntries(response.headers.entries()));

            if (!response.ok) {
                const errorText = await response.text();
                console.error('❌ [VSL Player] Error Response:', errorText);
                throw new Error('Failed to load initial data');
            }

            const result = await response.json();
            
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log('📥 [VSL Player] RESPONSE DATA: /api/vsl/initial-data');
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            //console.log('Full Response123:', JSON.stringify(result, null, 2));
            if (result.data) {
                console.log('Data Summary:');
                console.log('  - Name:', result.data.name);
                console.log('  - Date of Birth:', result.data.dateOfBirth);
                console.log('  - Sun Sign:', result.data.sunSign);
                console.log('  - Moon Sign:', result.data.moonSign);
                console.log('  - Rising Sign:', result.data.risingSign);
                console.log('  - Moon Phase:', result.data.moonPhase);
                console.log('  - Chart Image URL:', result.data.chartImageUrl);
                console.log('  - Subtitle Content Keys:', result.data.subtitleContent ? Object.keys(result.data.subtitleContent) : 'null');
            }
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            
            if (result.success && result.data) {
                const { name, dateOfBirth, sunSign, moonSign, risingSign, moonPhase, chartImageUrl, subtitleContent } = result.data;
                
                this.userData = {
                    name,
                    dateOfBirth,
                    timeOfBirth: '12:00',
                    birthLocation: { name: '', lat: 0, lng: 0 },
                    gender: 'male',
                    concern: 'general',
                };
                
                this.astrologyData = {
                    sun: { sign: sunSign, degree: 0 },
                    moon: { sign: moonSign, degree: 0 },
                    rising: { sign: risingSign, degree: 0 },
                    moonPhase: moonPhase || null,
                    chartImageUrl,
                };
                
                // Preload chart image immediately
                if (chartImageUrl) {
                    this.screenPreloader.preloadImage(chartImageUrl).catch(err => {
                        console.warn('[VSLPlayer] Failed to preload chart image:', err);
                    });
                }
                
                this.subtitleContent = subtitleContent;
                
                const generatedScenes = this.generateSceneSequence(subtitleContent);
                this.scenes = generatedScenes;
                
                this.hasLoadedInitialDataRef = true;
                
                // Initialize components after data is loaded
                this.sceneManager.updateScenes();
                
                // Start preloading and auto-play first screen when ready
                this.autoPlayFirstScreen();
            }
        } catch (error) {
            console.error('[VSLPlayer] Error loading initial data:', error);
        }
    }

    async autoPlayFirstScreen() {
        try {
            console.log('[VSLPlayer] Starting auto-play setup for scene1 screen 1');
            
            // Start preloading and auto-play first screen when ready
            await this.screenPreloader.startPreloading();
            
            // Small delay to ensure everything is ready
            await new Promise(resolve => setTimeout(resolve, 100));
            
            // Auto-play scene1 screen 1 after preloading is complete
            console.log('[VSLPlayer] First screen preloaded, starting auto-play');
            await this.play();
            console.log('[VSLPlayer] Auto-play started successfully');
        } catch (err) {
            console.error('[VSLPlayer] Auto-play setup failed:', err);
            // Try to play anyway after a delay (screen might already be loaded)
            setTimeout(async () => {
                try {
                    console.log('[VSLPlayer] Retrying auto-play after delay');
                    await this.play();
                    console.log('[VSLPlayer] Auto-play retry successful');
                } catch (playErr) {
                    console.error('[VSLPlayer] Auto-play retry failed:', playErr);
                }
            }, 500);
        }
    }

    generateSceneSequence(subtitleContent) {
        if (!subtitleContent) {
            return [];
        }

        const sceneIds = [
            'scene1-opening',
            'scene2-sun-sign',
            'scene3-rising-sign',
            'scene4-moon-sign',
            'scene5-concern',
            'scene6-closing'
        ];
        
        return sceneIds.map(sceneId => {
            const sceneData = subtitleContent[sceneId];
            const screens = sceneData?.screens?.map(screen => ({
                screenId: screen.screenId,
                subtitle: screen.subtitle,
                mediaInfo: screen.mediaInfo, // Preserve mediaInfo for preloading
            })) || [];
            
            return {
                id: sceneId,
                transitions: {
                    enter: 'fade',
                    exit: 'fade',
                },
                screens,
            };
        });
    }

    async play() {
        // Ensure current screen has audioUrl + subtitle timings (fetch if missing)
        await this.ensureCurrentScreenAudio();

        const scene = this.scenes[this.currentScene];
        const screen = scene?.screens?.[this.currentScreen];

        if (screen?.audioUrl) {
            this.audioController.loadAudio(screen.audioUrl);
        } else {
            console.warn('[VSLPlayer] No audioUrl for current screen. Cannot start audio.', {
                sceneId: scene?.id,
                screenId: screen?.screenId,
                screen,
            });
            return;
        }

        this.isPlaying = true;
        this.audioController.play();
        this.startTimeUpdate();
        
        // Update subtitle renderer immediately to show subtitle when play starts
        if (this.subtitleRenderer) {
            this.subtitleRenderer.update();
        }
        
        // Start background music if not already started (user interaction required for autoplay)
        if (this.backgroundMusic && !this.backgroundMusic.hasStarted) {
            this.backgroundMusic.start();
        }
        
        // Preload next screen images/videos while current screen plays
        this.preloadNextScreenImages().catch(err => {
            console.warn('[VSLPlayer] Failed to preload next screen images:', err);
        });
    }

    async preloadNextScreenImages() {
        const currentScene = this.scenes[this.currentScene];
        if (!currentScene) return;
        
        let nextScene = currentScene;
        let nextScreenIndex = this.currentScreen + 1;
        
        // Check if there's a next screen in current scene
        if (nextScreenIndex >= (currentScene.screens?.length || 0)) {
            // Move to next scene
            if (this.currentScene + 1 >= this.scenes.length) {
                return; // No more screens
            }
            nextScene = this.scenes[this.currentScene + 1];
            nextScreenIndex = 0;
        }
        
        const nextScreen = nextScene.screens?.[nextScreenIndex];
        if (!nextScreen) return;
        
        // Preload images/videos for next screen
        await this.screenPreloader.preloadScreenImages(nextScene.id, nextScreen.screenId);
    }

    pause() {
        this.isPlaying = false;
        this.audioController.pause();
        this.stopTimeUpdate();
    }

    seek(time) {
        this.currentTime = time;
        this.audioController.seek(time);
    }

    startTimeUpdate() {
        if (this.timeIntervalRef) return;
        
        this.sceneStartTotalTimeRef = this.scenes.slice(0, this.currentScene).reduce((acc, s) => acc + (s.duration || 0), 0);
        const elapsedInCurrentScene = this.currentTime - this.sceneStartTotalTimeRef;
        this.sceneStartTimeRef = Date.now() - (elapsedInCurrentScene * 1000);
        
        this.timeIntervalRef = setInterval(() => {
            const elapsed = (Date.now() - this.sceneStartTimeRef) / 1000;
            const totalTime = this.sceneStartTotalTimeRef + elapsed;
            this.currentTime = totalTime;
            this.subtitleRenderer.update();
        }, 100);
    }

    stopTimeUpdate() {
        if (this.timeIntervalRef) {
            clearInterval(this.timeIntervalRef);
            this.timeIntervalRef = null;
        }
    }

    handleSceneChange() {
        if (this.currentScene !== this.lastSceneRef) {
            this.lastSceneRef = this.currentScene;
            this.sceneStartTotalTimeRef = this.scenes.slice(0, this.currentScene).reduce((acc, s) => acc + (s.duration || 0), 0);
            const elapsedInCurrentScene = this.currentTime - this.sceneStartTotalTimeRef;
            this.sceneStartTimeRef = Date.now() - (elapsedInCurrentScene * 1000);
        }
    }

    handleScreenChange() {
        // Handle screen transitions
        this.subtitleRenderer.update();
        // Update scene manager to reflect new screen
        if (this.sceneManager) {
            this.sceneManager.updateScenes();
        }
        
        // Manage chart image rotator for Scene 1
        if (this.chartImageRotator) {
            const currentScene = this.scenes[this.currentScene];
            const isScene1 = this.currentScene === 0 || currentScene?.id === 'scene1-opening';
            const isScreen2 = this.currentScreen === 1; // screen-2 is index 1
            const isScreen3 = this.currentScreen === 2; // screen-3 is index 2
            const isScreen4 = this.currentScreen === 3; // screen-4 is index 3
            const isScreen5 = this.currentScreen === 4; // screen-5 is index 4
            const isScreen6 = this.currentScreen === 5; // screen-6 is index 5
            const isAfterScreen6 = this.currentScreen > 5;
            const isScene2 = this.currentScene === 1 || currentScene?.id === 'scene2-sun-sign';
            
            // Start rotator on Scene 1 screen 2, keep it running through screens 2-5
            if (isScene1 && (isScreen2 || isScreen3 || isScreen4 || isScreen5)) {
                if (!this.chartImageRotator.isActive) {
                    this.chartImageRotator.start();
                }
            }
            // Stop rotator when moving to screen 6 or Scene 2
            else if ((isScene1 && (isScreen6 || isAfterScreen6)) || isScene2) {
                this.chartImageRotator.stop();
            }
        }
        
        // Preload next screen images/videos when screen changes
        this.preloadNextScreenImages().catch(err => {
            console.warn('[VSLPlayer] Failed to preload next screen images:', err);
        });
    }
}

// Audio Controller
class AudioController {
    constructor(player) {
        this.player = player;
        this.audioElement = null;
        this.currentAudioUrl = null;
        this.isPlaying = false;
        
        this.init();
    }

    init() {
        this.audioElement = document.createElement('audio');
        this.audioElement.preload = 'auto';
        this.audioElement.crossOrigin = 'anonymous';
        this.audioElement.className = 'hidden';
        document.body.appendChild(this.audioElement);
        
        this.audioElement.addEventListener('timeupdate', () => this.onTimeUpdate());
        this.audioElement.addEventListener('ended', () => this.onEnded());
        this.audioElement.addEventListener('error', (e) => this.onError(e));
        
        window.__vslAudioRef = { current: this.audioElement };
    }

    loadAudio(url) {
        if (this.currentAudioUrl === url) return;
        
        this.currentAudioUrl = url;
        this.audioElement.src = url;
        this.audioElement.load();
    }

    play() {
        if (this.audioElement && this.audioElement.src) {
            const playPromise = this.audioElement.play();
            if (playPromise !== undefined) {
                playPromise
                    .then(() => {
                        this.isPlaying = true;
                    })
                    .catch((error) => {
                        console.warn('[AudioController] Play failed:', error);
                    });
            }
        }
    }

    pause() {
        if (this.audioElement) {
            this.audioElement.pause();
            this.isPlaying = false;
        }
    }

    seek(time) {
        if (this.audioElement) {
            this.audioElement.currentTime = time;
        }
    }

    getCurrentTime() {
        return this.audioElement ? this.audioElement.currentTime : 0;
    }

    getDuration() {
        return this.audioElement ? this.audioElement.duration : 0;
    }

    onTimeUpdate() {
        // Handled by player's time update
    }

    onEnded() {
        this.isPlaying = false;
        
        // Handle next screen/scene transition
        const player = this.player;
        const currentScene = player.scenes[player.currentScene];
        
        if (!currentScene) return;
        
        // Stop at Scene1 screen 6 (scene index 0 or sceneId 'scene1-opening', screen index 5 or screenId 'screen-6')
        const currentScreen = currentScene.screens?.[player.currentScreen];
        const isScene1 = player.currentScene === 0 || currentScene.id === 'scene1-opening';
        const isScreen6 = player.currentScreen === 5 || currentScreen?.screenId === 'screen-6';
        
        if (isScene1 && isScreen6) {
            console.log('[AudioController] Scene1 screen 6 finished - stopping playback', {
                sceneIndex: player.currentScene,
                sceneId: currentScene.id,
                screenIndex: player.currentScreen,
                screenId: currentScreen?.screenId
            });
            player.pause();
            // Ensure screen doesn't change by explicitly preventing any further transitions
            return;
        }
        
        // Check if there are more screens in the current scene
        if (player.currentScreen < (currentScene.screens?.length || 0) - 1) {
            // Move to next screen in current scene
            console.log('[AudioController] Moving to next screen:', {
                sceneId: currentScene.id,
                currentScreen: player.currentScreen,
                nextScreen: player.currentScreen + 1,
                totalScreens: currentScene.screens?.length || 0,
            });
            
            player.currentScreen++;
            player.handleScreenChange();
            
            // Check if next screen is noAudio (e.g., sales page)
            const nextScreenCheck = currentScene.screens?.[player.currentScreen];
            if (nextScreenCheck?.subtitle?.noAudio) {
                console.log('[AudioController] Next screen is noAudio, stopping playback and displaying screen');
                player.isPlaying = false;
                // Force render the subtitle
                if (player.subtitleRenderer) {
                    player.subtitleRenderer.displayedSubtitle = nextScreenCheck.subtitle;
                    player.subtitleRenderer.render();
                }
                return;
            }
            
            // Load and play next screen audio
            setTimeout(async () => {
                await player.ensureCurrentScreenAudio();
                const nextScreen = currentScene.screens?.[player.currentScreen];
                if (nextScreen?.audioUrl) {
                    this.loadAudio(nextScreen.audioUrl);
                    if (player.isPlaying) {
                        this.play();
                    }
                }
            }, 100);
        } else {
            // Move to next scene
            if (player.currentScene < player.scenes.length - 1) {
                console.log('[AudioController] Moving to next scene:', {
                    currentScene: player.currentScene,
                    nextScene: player.currentScene + 1,
                    totalScenes: player.scenes.length,
                });
                
                player.currentScene++;
                player.currentScreen = 0;
                player.handleSceneChange();
                player.handleScreenChange();
                
                // Load and play first screen of next scene
                setTimeout(async () => {
                    await player.ensureCurrentScreenAudio();
                    const nextScene = player.scenes[player.currentScene];
                    const nextScreen = nextScene?.screens?.[0];
                    if (nextScreen?.audioUrl) {
                        this.loadAudio(nextScreen.audioUrl);
                        if (player.isPlaying) {
                            this.play();
                        }
                    }
                }, 100);
            } else {
                // All scenes finished
                console.log('[AudioController] All scenes finished');
                player.pause();
            }
        }
    }

    onError(e) {
        console.error('[AudioController] Audio error:', e);
        this.isPlaying = false;
    }
}

// Subtitle Renderer
class SubtitleRenderer {
    constructor(player) {
        this.player = player;
        this.container = null;
        this.displayedSubtitle = null;
        this.lastSubtitleIdRef = null;
        this.audioTimeRef = 0;
        this.isTransitioning = false;
        this.fadeTimeout = null;
        
        this.init();
    }

    init() {
        const root = document.getElementById('vsl-player-root');
        if (!root) {
            console.error('[SubtitleRenderer] Root element not found');
            return;
        }
        
        this.container = document.createElement('div');
        this.container.className = 'subtitle-container';
        this.container.style.cssText = 'position: absolute; inset: 0; width: 100%; height: 100%; z-index: 30; pointer-events: none; opacity: 1;';
        root.appendChild(this.container);
        
        // Event delegation for button clicks (e.g. "LET'S GET STARTED" on Scene1 screen 6)
        // Using delegation so it works regardless of re-renders
        this.container.addEventListener('click', (e) => {
            const btn = e.target.closest('.vsl-button-twinkle');
            if (!btn) return;
            
            console.log('[SubtitleRenderer] Button clicked - continuing to next screen');
            const player = this.player;
            const currentScene = player.scenes[player.currentScene];
            if (!currentScene) return;
            
            if (player.currentScreen < (currentScene.screens?.length || 0) - 1) {
                player.currentScreen++;
                player.handleScreenChange();
                setTimeout(async () => {
                    await player.ensureCurrentScreenAudio();
                    const nextScreen = currentScene.screens?.[player.currentScreen];
                    if (nextScreen?.audioUrl) {
                        player.audioController.loadAudio(nextScreen.audioUrl);
                        player.isPlaying = true;
                        player.audioController.play();
                        player.startTimeUpdate();
                    }
                }, 100);
            } else {
                if (player.currentScene < player.scenes.length - 1) {
                    player.currentScene++;
                    player.currentScreen = 0;
                    player.handleSceneChange();
                    player.handleScreenChange();
                    setTimeout(async () => {
                        await player.ensureCurrentScreenAudio();
                        const nextScene = player.scenes[player.currentScene];
                        const nextScreen = nextScene?.screens?.[0];
                        if (nextScreen?.audioUrl) {
                            player.audioController.loadAudio(nextScreen.audioUrl);
                            player.isPlaying = true;
                            player.audioController.play();
                            player.startTimeUpdate();
                        }
                    }, 100);
                }
            }
        });
        
        this.update();
    }

    update() {
        if (!this.player.scenes.length || this.player.currentScene >= this.player.scenes.length) {
            this.clear();
            return;
        }

        const currentSceneData = this.player.scenes[this.player.currentScene];
        const currentScreenData = currentSceneData?.screens?.[this.player.currentScreen];
        
        if (!currentScreenData || !currentScreenData.subtitle) {
            this.clear();
            return;
        }

        const subtitle = currentScreenData.subtitle;
        const audioElement = this.player.audioController?.audioElement;
        
        // Check if we're at Scene1 screen 6 - if so, keep it displayed even after audio ends
        const isScene1 = this.player.currentScene === 0 || currentSceneData?.id === 'scene1-opening';
        const isScreen5 = this.player.currentScreen === 4 || currentScreenData?.screenId === 'screen-5';
        const isScreen6 = this.player.currentScreen === 5 || currentScreenData?.screenId === 'screen-6';
        const isScene1Screen5 = isScene1 && isScreen5;
        const isScene1Screen6 = isScene1 && isScreen6;
        
        // Check if this is a noAudio screen (e.g., sales page) - render once, then preserve DOM for scrolling
        const isNoAudio = subtitle?.noAudio === true;
        if (isNoAudio) {
            if (this.displayedSubtitle?.id !== subtitle.id) {
                this.displayedSubtitle = subtitle;
                this.render();
            }
            // Already rendered — skip re-render to preserve scroll position
            return;
        }
        
        if (this.player.isPlaying && audioElement && !audioElement.paused) {
            const currentAudioTime = audioElement.currentTime;
            this.audioTimeRef = currentAudioTime;
            
            // Check if we should fade out chart image 2 seconds before Scene 1 screen 5 ends
            if (isScene1Screen5 && this.player.chartImageRotator) {
                const timeRemaining = subtitle.endTime - currentAudioTime;
                if (timeRemaining <= 2 && timeRemaining > 0) {
                    // Start fade out 2 seconds before end
                    this.player.chartImageRotator.startFadeOut();
                }
            }
            
            if (currentAudioTime >= subtitle.startTime && currentAudioTime <= subtitle.endTime) {
                if (this.displayedSubtitle?.id !== subtitle.id) {
                    this.displayedSubtitle = subtitle;
                    this.render();
                }
            } else if (currentAudioTime > subtitle.endTime) {
                // Don't clear if we're at Scene1 screen 6 - keep it displayed
                if (!isScene1Screen6) {
                    this.clear();
                } else {
                    // Keep Scene1 screen 6 displayed even after audio ends
                    this.render();
                }
            }
        } else if (this.displayedSubtitle?.id === subtitle.id) {
            // Keep displaying if already shown (especially for Scene1 screen 6)
            // On Scene1 screen 6, don't re-render if already displayed to avoid fade transition
            if (!isScene1Screen6) {
                this.render();
            }
            // Otherwise, just keep it displayed without re-rendering
        } else if (isScene1Screen6) {
            // If we're at Scene1 screen 6, render it even if not playing
            this.displayedSubtitle = subtitle;
            this.render();
        } else {
            this.clear();
        }
    }

    render() {
        if (!this.displayedSubtitle || !this.container) return;

        // Check if there's existing content to fade out
        const hasExistingContent = this.container.children.length > 0;
        
        // Cancel any pending transition
        if (this.fadeTimeout) {
            clearTimeout(this.fadeTimeout);
            this.fadeTimeout = null;
        }
        
        if (hasExistingContent) {
            // Fade out existing content first
            this.isTransitioning = true;
            this.container.style.opacity = '0';
            
            // After fade out completes, render new content and fade in
            this.fadeTimeout = setTimeout(() => {
                this.renderContent();
                // Force reflow to ensure new content is rendered before fade in
                this.container.offsetHeight;
                this.container.style.opacity = '1';
                
                // Reset transition flag after fade in completes
                this.fadeTimeout = setTimeout(() => {
                    this.isTransitioning = false;
                    this.fadeTimeout = null;
                }, 500);
            }, 500); // Wait for fade out to complete (0.5s)
        } else {
            // No existing content - render and fade in immediately
            this.renderContent();
            this.container.style.opacity = '0';
            // Force reflow
            this.container.offsetHeight;
            this.container.style.opacity = '1';
        }
    }

    renderContent() {
        if (!this.displayedSubtitle || !this.container) return;

        this.container.innerHTML = '';

        // Sales page layout - scrollable full-page CTA
        if (this.displayedSubtitle.layout?.type === 'salesPage') {
            this.renderSalesPageLayout(this.displayedSubtitle.layout);
            this.container.style.pointerEvents = 'auto';
            return;
        }

        // Rich layout rendering
        if (this.displayedSubtitle.layout && this.displayedSubtitle.layout.sections) {
            // Sort sections by z-index: media (images/videos) first (lower z-index), then text sections (higher z-index)
            // This ensures proper stacking order in DOM - media renders first (behind), text renders on top
            const sortedSections = [...this.displayedSubtitle.layout.sections].sort((a, b) => {
                const aIsMedia = a.sectionType === 'image' || a.sectionType === 'video';
                const bIsMedia = b.sectionType === 'image' || b.sectionType === 'video';
                // Media (images/videos) come first (rendered first = lower in stack)
                if (aIsMedia && !bIsMedia) return -1;
                if (!aIsMedia && bIsMedia) return 1;
                return 0;
            });
            
            sortedSections.forEach(section => {
                const sectionEl = this.renderSection(section);
                if (sectionEl) {
                    this.container.appendChild(sectionEl);
                }
            });
            
            // Enable pointer-events on the container when buttons are present
            const hasButtons = this.container.querySelectorAll('.vsl-button-twinkle').length > 0;
            if (hasButtons) {
                this.container.style.pointerEvents = 'auto';
            }
        } else {
            // Plain text fallback
            const position = this.displayedSubtitle.position || 'bottom';
            const positionStyle = this.getSectionPositionStyle(position);
            
            // Get text style from subtitle if available, otherwise use defaults
            const textStyle = this.displayedSubtitle.style 
                ? this.getSegmentStyle(this.displayedSubtitle.style)
                : {
                    'color': '#FFFFFF',
                    'font-size': '1.125rem',
                    'font-weight': 'normal',
                    'text-shadow': '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)',
                };
            
            const textStyleStr = Object.entries(textStyle).map(([k, v]) => `${k}: ${v}`).join('; ');
            
            const subtitleEl = document.createElement('div');
            subtitleEl.style.cssText = Object.entries(positionStyle).map(([k, v]) => `${k}: ${v}`).join('; ') + ';';
            subtitleEl.className = 'subtitle-text';
            subtitleEl.innerHTML = `
                <div class="subtitle-bg-container">
                    <p style="${textStyleStr}">${this.displayedSubtitle.text}</p>
                </div>
            `;
            this.container.appendChild(subtitleEl);
        }
    }

    renderSection(section) {
        const posStyle = this.getSectionPositionStyle(section.position, section.margin);
        const sectionEl = document.createElement('div');
        
        // Set z-index based on section type and position
        // Text sections (top/bottom) should be above images/videos (center)
        if (section.sectionType === 'image' || section.sectionType === 'video') {
            // Image/Video sections (middle) get lower z-index
            posStyle['z-index'] = '10';
        } else {
            // Text sections (top/bottom) get higher z-index to appear above media
            posStyle['z-index'] = '20';
        }
        
        if (section.sectionType === 'birth-info-card') {
            // Use flexbox for perfect centering of birth-info-card
            posStyle.display = 'flex';
            posStyle['justify-content'] = 'center';
            posStyle['align-items'] = 'center';
            sectionEl.style.cssText = Object.entries(posStyle).map(([k, v]) => `${k}: ${v}`).join('; ') + ';';
            sectionEl.innerHTML = this.renderBirthInfoCard(section);
        } else if (section.sectionType === 'image') {
            // Add flex centering for image sections
            posStyle.display = 'flex';
            posStyle['justify-content'] = 'center';
            posStyle['align-items'] = 'center';
            sectionEl.style.cssText = Object.entries(posStyle).map(([k, v]) => `${k}: ${v}`).join('; ') + ';';
            sectionEl.innerHTML = this.renderImageSection(section);
        } else if (section.sectionType === 'video') {
            // Add flex centering for video sections
            posStyle.display = 'flex';
            posStyle['justify-content'] = 'center';
            posStyle['align-items'] = 'center';
            sectionEl.style.cssText = Object.entries(posStyle).map(([k, v]) => `${k}: ${v}`).join('; ') + ';';
            const videoElement = this.renderVideoSection(section);
            if (videoElement) {
                sectionEl.appendChild(videoElement);
            }
        } else {
            sectionEl.style.cssText = Object.entries(posStyle).map(([k, v]) => `${k}: ${v}`).join('; ') + ';';
            sectionEl.innerHTML = this.renderTextSection(section);
        }
        
        return sectionEl;
    }

    renderTextSection(section) {
        const hasBackground = section.background !== false;
        const alignment = section.alignment || 'center';
        
        let html = '<div style="line-height: 1.4; text-align: ' + alignment + ';">';
        (section.segments || []).forEach(segment => {
            const style = this.getSegmentStyle(segment.style, segment.elementType);
            const styleStr = Object.entries(style).map(([k, v]) => `${k}: ${v}`).join('; ');
            const text = segment.text.replace(/\n/g, '<br>');
            
            // Render as button if elementType is 'button', otherwise as span
            if (segment.elementType === 'button') {
                html += `<button style="${styleStr}; pointer-events: auto;" class="vsl-button-twinkle">${text}</button>`;
            } else {
                const isItalic = segment.style?.fontStyle === 'italic';
                const inner = isItalic ? `<em>${text}</em>` : text;
                html += `<span style="${styleStr}">${inner}</span>`;
            }
        });
        html += '</div>';
        
        if (hasBackground) {
            html = `<div class="subtitle-bg-container-light">${html}</div>`;
        }
        
        return html;
    }

    renderBirthInfoCard(section) {
        const columns = section.columns || [];
        let html = '<div style="display: inline-flex; border-radius: 0.75rem; border: 1px solid rgba(180, 180, 200, 0.2); margin-bottom: 1rem; background-color: rgba(15, 20, 40, 0.55); padding: 1rem 2.5rem; gap: 3rem;">';
        
        columns.forEach(col => {
            html += `
                <div style="text-align: center;">
                    <p style="color: #FAED7D; font-size: 1rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 0.35rem; text-shadow: 0 1px 2px rgba(0,0,0,0.5), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15);">${col.label}</p>
                    <p style="color: #FFFFFF; font-size: 1.25rem; font-weight: 400; text-shadow: 0 1px 2px rgba(0,0,0,0.5), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15);">${col.value}</p>
                </div>
            `;
        });
        
        html += '</div>';
        return html;
    }

    renderImageSection(section) {
        const imageUrl = section.imageUrl || this.player.astrologyData?.chartImageUrl;
        if (!imageUrl) return '';
        
        const imageStyle = section.imageStyle || {};
        const styleStr = Object.entries({
            width: imageStyle.width || '462px',
            height: imageStyle.height || '462px',
            maxWidth: imageStyle.maxWidth || '90vw',
            borderRadius: imageStyle.borderRadius || '0.5rem',
            objectFit: 'contain',
            boxShadow: '0 20px 60px rgba(0,0,0,0.5)',
        }).map(([k, v]) => `${k}: ${v}`).join('; ');
        
        return `<img src="${imageUrl}" alt="Natal Chart" style="${styleStr}" class="transition-opacity" loading="eager" />`;
    }

    renderVideoSection(section) {
        const videoUrl = section.videoUrl;
        if (!videoUrl) return null;
        
        const videoStyle = section.videoStyle || {};
        const styleStr = Object.entries({
            width: videoStyle.width || '600px',
            height: videoStyle.height || '600px',
            maxWidth: videoStyle.maxWidth || '90vw',
            maxHeight: videoStyle.maxHeight || 'none',
            minWidth: videoStyle.minWidth || 'none',
            minHeight: videoStyle.minHeight || 'none',
            borderRadius: videoStyle.borderRadius || '0.5rem',
            objectFit: 'contain',
            boxShadow: '0 20px 60px rgba(0,0,0,0.5)',
            opacity: section.fadeIn ? '0' : '1',
            transition: section.fadeIn ? 'opacity 0.5s ease-in-out' : 'none',
        }).map(([k, v]) => `${k}: ${v}`).join('; ');
        
        // Check if video is preloaded
        const isPreloaded = this.player.screenPreloader?.preloadedVideos?.has(videoUrl);
        const preloadedVideo = isPreloaded ? this.player.screenPreloader.preloadedVideos.get(videoUrl) : null;
        
        const video = preloadedVideo ? preloadedVideo.cloneNode(true) : document.createElement('video');
        
        if (!preloadedVideo) {
            video.src = videoUrl;
            video.preload = 'auto';
        }
        
        video.style.cssText = styleStr;
        video.className = 'transition-opacity';
        video.muted = section.muted !== false; // Default to muted unless specified
        video.loop = section.loop || false;
        video.autoplay = section.autoplay !== false; // Default to autoplay
        video.playsInline = true;
        video.controls = section.controls || false;
        
        // Handle fade-in with delay
        if (section.fadeIn && section.fadeInDelay) {
            setTimeout(() => {
                if (video && video.parentNode) {
                    video.style.opacity = '1';
                }
            }, section.fadeInDelay);
        } else if (section.fadeIn) {
            // Fade in immediately if no delay specified
            setTimeout(() => {
                if (video && video.parentNode) {
                    video.style.opacity = '1';
                }
            }, 100);
        }
        
        // Keep video visible after it ends (don't hide it)
        video.addEventListener('ended', () => {
            // Video stays visible - do nothing
        }, { once: true });
        
        return video;
    }

    // ─── Sales Page Rendering ───────────────────────────────────────────

    renderSalesPageLayout(layout) {
        const scrollContainer = document.createElement('div');
        scrollContainer.className = 'sales-page-scroll';

        const inner = document.createElement('div');
        inner.className = 'sales-page-inner';

        (layout.sections || []).forEach(section => {
            const el = this.renderSalesPageSection(section);
            if (el) inner.appendChild(el);
        });

        scrollContainer.appendChild(inner);
        this.container.appendChild(scrollContainer);
    }

    renderSalesPageSection(section) {
        const type = section.sectionType;
        if (type === 'testimonials') return this.renderTestimonialsSection(section);
        if (type === 'ctaCard') return this.renderCtaCardSection(section);
        if (type === 'guaranteeCard') return this.renderGuaranteeCardSection(section);
        if (type === 'finalCta') return this.renderFinalCtaSection(section);
        return null;
    }

    renderTestimonialsSection(section) {
        const wrap = document.createElement('div');
        wrap.className = 'sp-testimonials';

        // Heading
        const h = document.createElement('h2');
        h.className = 'sp-testimonials-heading';
        h.textContent = section.heading || '';
        wrap.appendChild(h);

        if (section.headingHighlight) {
            const hh = document.createElement('h2');
            hh.className = 'sp-testimonials-heading-highlight';
            hh.textContent = section.headingHighlight;
            wrap.appendChild(hh);
        }

        // Cards grid
        const grid = document.createElement('div');
        grid.className = 'sp-testimonials-grid';

        (section.items || []).forEach(item => {
            const card = document.createElement('div');
            card.className = 'sp-testimonial-card';
            const avatarHtml = item.avatar
                ? `<img class="sp-testimonial-avatar" src="${item.avatar}" alt="${item.name || ''}">`
                : `<div class="sp-testimonial-avatar">${item.initials || ''}</div>`;
            card.innerHTML = `
                <div class="sp-testimonial-header">
                    ${avatarHtml}
                    <div>
                        <div class="sp-testimonial-name">${item.name || ''}</div>
                        <div class="sp-testimonial-stars">${'★'.repeat(item.stars || 5)}</div>
                    </div>
                </div>
                <p class="sp-testimonial-text">${item.text || ''}</p>
            `;
            grid.appendChild(card);
        });
        wrap.appendChild(grid);

        // Dots
        const dots = document.createElement('div');
        dots.className = 'sp-dots';
        dots.innerHTML = '<span class="sp-dot"></span><span class="sp-dot active"></span><span class="sp-dot"></span>';
        wrap.appendChild(dots);

        return wrap;
    }

    renderCtaCardSection(section) {
        const card = document.createElement('div');
        card.className = 'sp-cta-card';

        // Heading
        const heading = document.createElement('h2');
        heading.className = 'sp-cta-heading';
        if (section.heading) {
            const strong = document.createElement('strong');
            strong.textContent = section.heading;
            heading.appendChild(strong);
        }
        if (section.headingSuffix) {
            heading.appendChild(document.createTextNode(section.headingSuffix));
        }
        card.appendChild(heading);

        // Segments as paragraphs
        (section.segments || []).forEach(seg => {
            if (!seg.text) return;
            const style = this.getSegmentStyle(seg.style);
            const styleStr = Object.entries(style).map(([k, v]) => `${k}: ${v}`).join('; ');
            const text = seg.text.replace(/\n/g, '<br>');

            // Yellow bold segments → highlight style
            const isHighlight = seg.style?.color === '#FAED7D' && (seg.style?.fontWeight === 'bold' || seg.style?.fontWeight === '700');

            const p = document.createElement('p');
            p.className = isHighlight ? 'sp-cta-highlight' : 'sp-cta-paragraph';
            p.style.cssText = styleStr;
            p.innerHTML = text;
            card.appendChild(p);
        });

        return card;
    }

    renderGuaranteeCardSection(section) {
        const card = document.createElement('div');
        card.className = 'sp-guarantee-card';

        (section.segments || []).forEach(seg => {
            if (!seg.text) return;
            const style = this.getSegmentStyle(seg.style);
            const styleStr = Object.entries(style).map(([k, v]) => `${k}: ${v}`).join('; ');
            const text = seg.text.replace(/\n/g, '<br>');

            if (seg.highlightBox) {
                // Render inside highlight box
                const box = document.createElement('div');
                box.className = 'sp-guarantee-highlight-box';
                const p = document.createElement('p');
                p.style.cssText = styleStr;
                p.innerHTML = text;
                box.appendChild(p);
                card.appendChild(box);
            } else {
                const p = document.createElement('p');
                p.className = 'sp-guarantee-paragraph';
                p.style.cssText = styleStr;
                p.innerHTML = text;
                card.appendChild(p);
            }
        });

        return card;
    }

    renderFinalCtaSection(section) {
        const wrap = document.createElement('div');
        wrap.className = 'sp-final-cta';

        (section.segments || []).forEach(seg => {
            if (!seg.text) return;

            if (seg.elementType === 'button') {
                const btn = document.createElement('a');
                btn.className = 'sp-cta-button vsl-button-twinkle';
                btn.href = seg.buttonUrl || '/checkout';
                btn.textContent = seg.text;
                btn.style.pointerEvents = 'auto';
                wrap.appendChild(btn);
            } else {
                const style = this.getSegmentStyle(seg.style);
                const styleStr = Object.entries(style).map(([k, v]) => `${k}: ${v}`).join('; ');
                const text = seg.text.replace(/\n/g, '<br>');
                const p = document.createElement('p');
                p.className = 'sp-final-cta-paragraph';
                p.style.cssText = styleStr;
                p.innerHTML = text;
                wrap.appendChild(p);
            }
        });

        return wrap;
    }

    // ─── End Sales Page Rendering ────────────────────────────────────────

    getSegmentStyle(style, elementType = null) {
        if (!style) return {};
        
        // Convert camelCase to kebab-case for CSS properties
        const toKebabCase = (str) => str.replace(/([A-Z])/g, '-$1').toLowerCase();
        
        const css = {};
        
        // Button-specific styles
        if (elementType === 'button') {
            if (style.backgroundColor) css['background-color'] = style.backgroundColor;
            if (style.padding) css.padding = style.padding;
            if (style.borderRadius) css['border-radius'] = style.borderRadius;
            if (style.border) css.border = style.border;
            if (style.cursor) css.cursor = style.cursor;
            if (style.boxShadow) css['box-shadow'] = style.boxShadow;
            if (style.textTransform) css['text-transform'] = style.textTransform;
            if (style.transition) css.transition = style.transition;
            if (style.animation) css.animation = style.animation;
            // Don't add text shadow glow for buttons (they have box-shadow instead)
            if (style.textShadow) css['text-shadow'] = style.textShadow;
        } else {
            // Text-specific styles (original behavior)
            // Add very faint glow to all text (combine with existing textShadow if present)
            const faintGlow = '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)';
            if (style.textShadow) {
                // Combine existing textShadow with faint glow
                css['text-shadow'] = `${style.textShadow}, ${faintGlow}`;
            } else {
                // Add faint glow if no textShadow specified
                css['text-shadow'] = faintGlow;
            }
        }
        
        // Common styles for both text and buttons
        if (style.color) css.color = style.color;
        if (style.letterSpacing) css['letter-spacing'] = style.letterSpacing;
        if (style.fontSize) css['font-size'] = style.fontSize;
        if (style.fontFamily) css['font-family'] = style.fontFamily;
        
        if (style.fontWeight === 'bold') css['font-weight'] = '700';
        else if (style.fontWeight === 'semibold') css['font-weight'] = '600';
        else if (style.fontWeight === 'medium') css['font-weight'] = '500';
        else if (style.fontWeight) css['font-weight'] = style.fontWeight;
        
        // Add text-stroke for thicker appearance (for big and yellowBig fonts)
        if (style.textStroke && style.textStrokeColor) {
            css['-webkit-text-stroke'] = `${style.textStroke} ${style.textStrokeColor}`;
            css['text-stroke'] = `${style.textStroke} ${style.textStrokeColor}`;
        }
        
        if (style.fontStyle === 'italic') css['font-style'] = 'italic';
        
        return css;
    }

    getSectionPositionStyle(position, margin) {
        const css = {
            position: 'absolute',
            left: '50%',
            transform: 'translateX(-50%)',
            width: '100%',
            'max-width': '64rem',
            padding: '0 1rem',
        };
        
        if (position === 'top') {
            css.top = '0';
            if (margin?.top) css['margin-top'] = margin.top;
        } else if (position === 'bottom') {
            css.bottom = '0';
            if (margin?.bottom) css['margin-bottom'] = margin.bottom;
            if (margin?.top) css['margin-top'] = margin.top; // Allow top margin to move bottom-positioned elements up
        } else if (position === 'center') {
            css.top = '50%';
            css.transform = 'translate(-50%, -50%)';
            if (margin?.top) css['margin-top'] = margin.top;
        }
        
        return css;
    }

    clear() {
        if (this.container) {
            // Cancel any pending render transitions
            if (this.fadeTimeout) {
                clearTimeout(this.fadeTimeout);
                this.fadeTimeout = null;
            }
            
            // Check if there's content to fade out
            const hasContent = this.container.children.length > 0;
            
            if (hasContent) {
                // Fade out before clearing
                this.isTransitioning = true;
                this.container.style.opacity = '0';
                
                // Clear after fade out completes
                this.fadeTimeout = setTimeout(() => {
                    this.container.innerHTML = '';
                    this.container.style.pointerEvents = 'none';
                    this.container.style.opacity = '1'; // Reset for next render
                    this.isTransitioning = false;
                    this.fadeTimeout = null;
                }, 500); // Wait for fade out to complete (0.5s)
            } else {
                // No content - clear immediately
                this.container.innerHTML = '';
                this.container.style.pointerEvents = 'none';
                this.container.style.opacity = '1'; // Reset for next render
            }
        }
        this.displayedSubtitle = null;
    }
}

// Chart Image Rotator - Persistent rotating chart image for Scene 1
class ChartImageRotator {
    constructor(player) {
        this.player = player;
        this.container = null;
        this.imageEl = null;
        this.isActive = false;
        this.isFadingOut = false;
    }

    init() {
        const root = document.getElementById('vsl-player-root');
        if (!root) {
            console.error('[ChartImageRotator] Root element not found');
            return;
        }

        this.container = document.createElement('div');
        this.container.className = 'chart-image-rotator';
        this.container.style.cssText = `
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 15;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        root.appendChild(this.container);
    }

    start() {
        if (this.isActive) return;

        const imageUrl = this.player.astrologyData?.chartImageUrl;
        if (!imageUrl) {
            console.warn('[ChartImageRotator] No chart image URL available');
            return;
        }

        this.isActive = true;

        // Create image element if it doesn't exist
        if (!this.imageEl) {
            this.imageEl = document.createElement('img');
            this.imageEl.src = imageUrl;
            this.imageEl.alt = 'Natal Chart';
            this.imageEl.style.cssText = `
                width: min(40vw, 462px);
                height: auto;
                max-width: 90vw;
                max-height: 50vh;
                min-width: 200px;
                min-height: 200px;
                border-radius: 0.5rem;
                object-fit: contain;
                margin-top: 3rem;
                animation: chart-rotate 20s linear infinite;
                opacity: 0;
                transition: opacity 0.5s ease-in-out;
            `;
            this.container.appendChild(this.imageEl);
        } else {
            // Show existing image and ensure animation continues
            this.container.style.display = 'flex';
            this.imageEl.style.animation = 'chart-rotate 20s linear infinite';
            this.imageEl.style.opacity = '0';
            this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
        }

        // Fade in after 2 seconds
        setTimeout(() => {
            if (this.isActive && this.imageEl) {
                this.imageEl.style.opacity = '1';
            }
        }, 2000);
    }

    startFadeOut() {
        if (this.isFadingOut || !this.isActive) return;

        this.isFadingOut = true;

        // Fade out the image
        if (this.imageEl) {
            this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
            this.imageEl.style.opacity = '0';
        }
    }

    stop() {
        if (!this.isActive) return;

        this.isActive = false;

        // If already fading out, just mark as inactive and let fade complete
        if (this.isFadingOut) {
            // The fade out is already in progress, just wait for it to complete
            setTimeout(() => {
                if (this.imageEl) {
                    this.imageEl.style.animation = 'none';
                }
                if (this.container) {
                    this.container.style.display = 'none';
                }
                this.isFadingOut = false;
            }, 500);
            return;
        }

        // Fade out the image if not already fading
        if (this.imageEl) {
            this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
            this.imageEl.style.opacity = '0';
        }
        
        // Hide container after fade out completes
        setTimeout(() => {
            if (this.imageEl) {
                this.imageEl.style.animation = 'none';
            }
            if (this.container) {
                this.container.style.display = 'none';
            }
            this.isFadingOut = false;
        }, 500); // Wait for fade out to complete
    }

    destroy() {
        this.stop();
        if (this.container && this.container.parentNode) {
            this.container.parentNode.removeChild(this.container);
        }
        this.container = null;
        this.imageEl = null;
    }
}

// Scene Manager
class SceneManager {
    constructor(player) {
        this.player = player;
        this.container = null;
        this.isTransitioning = false;
        this.videoEl = null; // Store video element to reuse
        
        this.init();
    }

    init() {
        const root = document.getElementById('vsl-player-root');
        if (!root) {
            console.error('[SceneManager] Root element not found');
            return;
        }
        
        this.container = document.createElement('div');
        this.container.className = 'scene-manager';
        this.container.style.cssText = 'position: relative; width: 100%; height: 100vh; overflow: hidden;';
        root.appendChild(this.container);
        
        // Create video element once - it will persist across screen changes
        this.videoEl = document.createElement('video');
        this.videoEl.src = '/images/backgrounds/main-background.webm';
        this.videoEl.loop = true;
        this.videoEl.autoplay = true;
        this.videoEl.muted = true;
        this.videoEl.playsInline = true;
        this.videoEl.style.cssText = `
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
        `;
        this.container.appendChild(this.videoEl);
        
        this.updateScenes();
    }

    updateScenes() {
        if (!this.container) return;
        
        const currentScene = this.player.scenes[this.player.currentScene];
        if (!currentScene) return;
        
        // Remove only the scene container, not the video element
        const existingSceneEl = this.container.querySelector('.scene-container');
        if (existingSceneEl) {
            existingSceneEl.remove();
        }
        
        const sceneEl = document.createElement('div');
        sceneEl.className = 'scene-container';
        sceneEl.style.cssText = `
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        `;
        
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.4); z-index: 1;';
        sceneEl.appendChild(overlay);
        
        // Play/Pause button - HIDDEN
        // const controls = document.createElement('div');
        // controls.style.cssText = 'position: absolute; top: 1rem; left: 1rem; z-index: 20;';
        // const playPauseBtn = document.createElement('button');
        // playPauseBtn.id = 'play-pause-btn';
        // playPauseBtn.className = 'vsl-play-pause-btn';
        // playPauseBtn.textContent = this.player.isPlaying ? 'Pause' : 'Play';
        // controls.appendChild(playPauseBtn);
        // sceneEl.appendChild(controls);
        
        // Bind click handler to the button element directly
        // playPauseBtn.addEventListener('click', async () => {
        //     if (this.player.isPlaying) {
        //         this.player.pause();
        //         playPauseBtn.textContent = 'Play';
        //     } else {
        //         try {
        //             await this.player.play();
        //             playPauseBtn.textContent = 'Pause';
        //         } catch (error) {
        //             console.error('[SceneManager] Play failed:', error);
        //             playPauseBtn.textContent = 'Play';
        //         }
        //     }
        // });
        
        this.container.appendChild(sceneEl);
    }

    getCurrentScreen() {
        const currentScene = this.player.scenes[this.player.currentScene];
        return currentScene?.screens?.[this.player.currentScreen] || null;
    }

    preloadNextScreen() {
        // Preload logic handled by ScreenPreloader
    }
}

// Screen Preloader
class ScreenPreloader {
    constructor(player) {
        this.player = player;
        this.preloadQueue = [];
        this.isPreloading = false;
        this.loadedScreens = new Set();
        this.preloadedImages = new Set();
        this.preloadedVideos = new Map(); // Track video elements and their state
        
        this.init();
    }

    init() {
        // Start preloading after scenes are loaded
    }

    async startPreloading() {
        if (this.isPreloading) {
            console.warn('[ScreenPreloader] Already preloading, skipping');
            // Return a resolved promise so auto-play can still proceed
            return Promise.resolve();
        }
        
        if (!this.player.subtitleContent) {
            console.warn('[ScreenPreloader] No subtitle content available');
            // Return a resolved promise so auto-play can still proceed (might already be loaded)
            return Promise.resolve();
        }
        
        this.isPreloading = true;
        this.buildPreloadQueue();
        
        try {
            // Preload first screen immediately and wait for it to complete
            const firstScreen = this.getFirstScreen();
            if (firstScreen) {
                const screenKey = `${firstScreen.sceneId}-${firstScreen.screenId}`;
                // Check if already loaded
                if (this.loadedScreens.has(screenKey)) {
                    console.log('[ScreenPreloader] First screen already loaded:', screenKey);
                    this.isPreloading = false;
                    return Promise.resolve();
                }
                
                await this.preloadScreen(firstScreen.sceneId, firstScreen.screenId, firstScreen.subtitleText);
                console.log('[ScreenPreloader] First screen preloaded, ready for auto-play');
            } else {
                console.warn('[ScreenPreloader] No first screen found to preload');
            }
            
            // Preload remaining screens in background (don't wait)
            this.preloadRemainingScreens();
        } catch (error) {
            console.error('[ScreenPreloader] Error during preloading:', error);
            // Don't throw - let auto-play try anyway
        } finally {
            this.isPreloading = false;
        }
    }
    
    async preloadRemainingScreens() {
        // Preload remaining screens in background
        for (const item of this.preloadQueue) {
            if (!this.loadedScreens.has(`${item.sceneId}-${item.screenId}`)) {
                // Don't await - let it preload in background
                this.preloadScreen(item.sceneId, item.screenId, item.subtitleText).catch(err => {
                    console.warn(`[ScreenPreloader] Failed to preload ${item.sceneId}-${item.screenId}:`, err);
                });
            }
        }
    }

    buildPreloadQueue() {
        this.preloadQueue = [];
        
        this.player.scenes.forEach(scene => {
            if (scene.screens) {
                scene.screens.forEach(screen => {
                    const screenKey = `${scene.id}-${screen.screenId}`;
                    if (this.loadedScreens.has(screenKey)) return;
                    
                    const subtitleText = screen.subtitle?.text || 
                        this.player.subtitleContent?.[scene.id]?.screens?.find(s => s.screenId === screen.screenId)?.subtitle?.text;
                    
                    if (subtitleText && subtitleText.length <= 2000) {
                        this.preloadQueue.push({
                            sceneId: scene.id,
                            screenId: screen.screenId,
                            subtitleText,
                        });
                    }
                });
            }
        });
    }

    getFirstScreen() {
        if (this.player.scenes.length === 0) return null;
        
        const firstScene = this.player.scenes[0];
        const firstScreen = firstScene?.screens?.[0];
        if (!firstScreen) return null;
        
        const subtitleText = firstScreen.subtitle?.text || 
            this.player.subtitleContent?.[firstScene.id]?.screens?.find(s => s.screenId === firstScreen.screenId)?.subtitle?.text;
        
        if (subtitleText && subtitleText.length <= 2000) {
            return {
                sceneId: firstScene.id,
                screenId: firstScreen.screenId,
                subtitleText,
            };
        }
        
        return null;
    }

    async preloadScreen(sceneId, screenId, subtitleText, retries = 3) {
        const screenKey = `${sceneId}-${screenId}`;
        
        try {
            const requestBody = {
                sceneId,
                screenId,
                subtitleText,
                voiceId: 'Hades',
            };
            
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log(`📤 [VSL Player] REQUEST: /api/vsl/screen-audio (${screenKey})`);
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log('Request Body:', JSON.stringify(requestBody, null, 2));
            console.log('Subtitle Text Length:', subtitleText?.length || 0);
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            
            const response = await fetch('/api/vsl/screen-audio', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(requestBody),
            });

            console.log(`📥 [VSL Player] RESPONSE: /api/vsl/screen-audio (${screenKey})`);
            console.log('Status:', response.status, response.statusText);

            if (!response.ok) {
                const errorText = await response.text();
                console.error(`❌ [VSL Player] Error Response (${screenKey}):`, errorText);
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const result = await response.json();
            
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            console.log(`📥 [VSL Player] RESPONSE DATA: /api/vsl/screen-audio (${screenKey})`);
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            //console.log('Full Response:', JSON.stringify(result, null, 2));
            if (result.data) {
                console.log('Data Summary:');
                console.log('  - Scene ID:', result.data.sceneId);
                console.log('  - Screen ID:', result.data.screenId);
                console.log('  - Duration:', result.data.duration, 'seconds');
                console.log('  - Subtitle:', result.data.subtitle?.text?.substring(0, 100) + '...');
            }
            console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            if (result.success && result.data) {
                const { audioUrl, subtitle, duration } = result.data;
                
                // Update screen data in scenes
                const scene = this.player.scenes.find(s => s.id === sceneId);
                if (scene) {
                    const screen = scene.screens.find(sc => sc.screenId === screenId);
                    if (screen) {
                        const existingSubtitle = screen.subtitle || {};
                        screen.audioUrl = audioUrl;
                        screen.subtitle = {
                            ...existingSubtitle,
                            id: existingSubtitle.id || subtitle.id || `subtitle-${screenId}`,
                            text: existingSubtitle.text || subtitle.text,
                            startTime: subtitle.startTime || 0,
                            endTime: subtitle.endTime || duration,
                            position: existingSubtitle.position || subtitle.position || 'bottom',
                            words: subtitle.words || [],
                            layout: existingSubtitle.layout, // Preserve layout
                            style: existingSubtitle.style, // Preserve style
                        };
                        screen.duration = duration;
                        screen.isLoaded = true;
                        
                        // Preload images/videos for this screen
                        await this.preloadScreenImages(sceneId, screenId);
                    }
                }
                
                this.loadedScreens.add(screenKey);
                return true;
            } else {
                throw new Error(result.error?.message || 'Unknown error');
            }
        } catch (error) {
            console.error(`[ScreenPreloader] Error loading screen ${screenKey} (${retries} retries left):`, error);
            
            if (retries > 0) {
                await new Promise(resolve => setTimeout(resolve, 1000));
                return this.preloadScreen(sceneId, screenId, subtitleText, retries - 1);
            }
            
            return false;
        }
    }

    updateScreenData(sceneId, screenId, data) {
        const scene = this.player.scenes.find(s => s.id === sceneId);
        if (scene) {
            const screen = scene.screens.find(sc => sc.screenId === screenId);
            if (screen) {
                Object.assign(screen, data);
            }
        }
    }

    // Preload a single image
    preloadImage(url) {
        if (!url || this.preloadedImages.has(url)) {
            return Promise.resolve();
        }
        
        return new Promise((resolve) => {
            const img = new Image();
            
            img.onload = () => {
                this.preloadedImages.add(url);
                console.log('[ScreenPreloader] Image preloaded:', url);
                resolve();
            };
            
            img.onerror = (error) => {
                console.warn('[ScreenPreloader] Image preload failed:', url, error);
                this.preloadedImages.add(url); // Mark as attempted
                resolve(); // Resolve anyway to not block
            };
            
            img.src = url;
        });
    }

    // Preload a single video
    preloadVideo(url) {
        if (!url) {
            return Promise.resolve();
        }
        
        // Check if already preloaded
        if (this.preloadedVideos.has(url)) {
            const video = this.preloadedVideos.get(url);
            if (video.readyState >= 3) { // HAVE_FUTURE_DATA or HAVE_ENOUGH_DATA
                return Promise.resolve();
            }
        }
        
        return new Promise((resolve) => {
            const video = document.createElement('video');
            video.preload = 'auto';
            video.muted = true; // Muted for preloading (autoplay restrictions)
            video.playsInline = true;
            video.style.display = 'none';
            video.style.position = 'absolute';
            video.style.width = '1px';
            video.style.height = '1px';
            video.style.opacity = '0';
            video.style.pointerEvents = 'none';
            document.body.appendChild(video);
            
            // Track loading progress
            let hasResolved = false;
            
            const onCanPlay = () => {
                if (!hasResolved) {
                    hasResolved = true;
                    this.preloadedVideos.set(url, video);
                    console.log('[ScreenPreloader] Video preloaded (canplay):', url);
                    cleanup();
                    resolve();
                }
            };
            
            const onLoadedData = () => {
                // Video metadata and first frame loaded
                if (!hasResolved) {
                    hasResolved = true;
                    this.preloadedVideos.set(url, video);
                    console.log('[ScreenPreloader] Video preloaded (loadeddata):', url);
                    cleanup();
                    resolve();
                }
            };
            
            const onError = (error) => {
                console.warn('[ScreenPreloader] Video preload failed:', url, error);
                cleanup();
                resolve(); // Resolve anyway to not block
            };
            
            const cleanup = () => {
                video.removeEventListener('canplay', onCanPlay);
                video.removeEventListener('loadeddata', onLoadedData);
                video.removeEventListener('error', onError);
            };
            
            video.addEventListener('canplay', onCanPlay);
            video.addEventListener('loadeddata', onLoadedData);
            video.addEventListener('error', onError);
            
            // Start loading
            video.src = url;
            video.load(); // Force load
            
            // Timeout fallback (resolve after 5 seconds even if not fully loaded)
            setTimeout(() => {
                if (!hasResolved) {
                    hasResolved = true;
                    this.preloadedVideos.set(url, video);
                    console.log('[ScreenPreloader] Video preload timeout (partial):', url);
                    cleanup();
                    resolve();
                }
            }, 5000);
        });
    }

    // Preload all media (images/videos) from a screen's layout
    async preloadScreenImages(sceneId, screenId) {
        const scene = this.player.scenes.find(s => s.id === sceneId);
        if (!scene) return;
        
        const screen = scene.screens?.find(sc => sc.screenId === screenId);
        if (!screen) return;
        
        const preloadPromises = [];
        
        // Use mediaInfo if available (from server)
        if (screen.mediaInfo) {
            const { format, url } = screen.mediaInfo;
            
            if (format === 'image' && url) {
                preloadPromises.push(this.preloadImage(url));
            } else if (format === 'video' && url) {
                preloadPromises.push(this.preloadVideo(url));
            } else if (format === 'subtitle') {
                // No preloading needed for text subtitles
            }
        } else {
            // Fallback: parse layout sections (backward compatibility)
            if (screen.subtitle?.layout?.sections) {
                screen.subtitle.layout.sections.forEach(section => {
                    if (section.sectionType === 'image' && section.imageUrl) {
                        preloadPromises.push(this.preloadImage(section.imageUrl));
                    } else if (section.sectionType === 'video' && section.videoUrl) {
                        preloadPromises.push(this.preloadVideo(section.videoUrl));
                    }
                });
            }
        }
        
        // Also preload chart image if used
        if (this.player.astrologyData?.chartImageUrl) {
            preloadPromises.push(this.preloadImage(this.player.astrologyData.chartImageUrl));
        }
        
        await Promise.all(preloadPromises);
    }
}

// Background Music
class BackgroundMusic {
    constructor(player) {
        this.player = player;
        this.audioElement = null;
        this.volume = 0.3;
        this.loop = true;
        this.hasStarted = false;
        this.isReady = false;
        this.autoplayBlocked = false;
        
        this.init();
    }

    init() {
        this.audioElement = document.createElement('audio');
        this.audioElement.src = '/audio/background-music.mp3';
        this.audioElement.preload = 'auto';
        this.audioElement.loop = this.loop;
        this.audioElement.volume = this.volume;
        this.audioElement.className = 'hidden';
        document.body.appendChild(this.audioElement);
        
        // Add error event listener
        this.audioElement.addEventListener('error', (e) => {
            console.error('[BackgroundMusic] Audio error:', {
                error: e,
                errorCode: this.audioElement.error?.code,
                errorMessage: this.audioElement.error?.message,
                networkState: this.audioElement.networkState,
                readyState: this.audioElement.readyState,
                src: this.audioElement.src
            });
            
            // Check for common error codes
            if (this.audioElement.error) {
                switch (this.audioElement.error.code) {
                    case 1: // MEDIA_ERR_ABORTED
                        console.error('[BackgroundMusic] Media loading aborted');
                        break;
                    case 2: // MEDIA_ERR_NETWORK
                        console.error('[BackgroundMusic] Network error loading audio');
                        break;
                    case 3: // MEDIA_ERR_DECODE
                        console.error('[BackgroundMusic] Audio decode error - file may be corrupted');
                        break;
                    case 4: // MEDIA_ERR_SRC_NOT_SUPPORTED
                        console.error('[BackgroundMusic] Audio format not supported');
                        break;
                }
            }
        });
        
        // Add load event listeners
        this.audioElement.addEventListener('loadstart', () => {
            console.log('[BackgroundMusic] Loading started');
        });
        
        this.audioElement.addEventListener('loadeddata', () => {
            console.log('[BackgroundMusic] Audio data loaded');
        });
        
        this.audioElement.addEventListener('canplay', () => {
            console.log('[BackgroundMusic] Audio can play');
            this.isReady = true;
            // Try to play automatically when ready
            if (!this.hasStarted) {
                this.play();
            }
        });
        
        this.audioElement.addEventListener('canplaythrough', () => {
            console.log('[BackgroundMusic] Audio can play through');
        });
        
        // Try to play if already ready (audio loaded before canplay event)
        if (this.audioElement.readyState >= 2 && !this.hasStarted) {
            this.play();
        }
        
        // Listen for user interaction to unblock autoplay if blocked
        const startOnInteraction = () => {
            if (!this.hasStarted && this.isReady && this.autoplayBlocked) {
                console.log('[BackgroundMusic] User interaction detected, attempting to play');
                this.play();
            }
        };
        
        // Add multiple interaction listeners to catch any user interaction
        document.addEventListener('click', startOnInteraction, { once: true, passive: true });
        document.addEventListener('touchstart', startOnInteraction, { once: true, passive: true });
        document.addEventListener('keydown', startOnInteraction, { once: true });
        document.addEventListener('mousedown', startOnInteraction, { once: true, passive: true });
    }

    play() {
        if (!this.audioElement) {
            console.error('[BackgroundMusic] Audio element not initialized');
            return;
        }
        
        if (this.hasStarted) {
            console.log('[BackgroundMusic] Already playing');
            return;
        }
        
        console.log('[BackgroundMusic] Attempting to play...', {
            readyState: this.audioElement.readyState,
            networkState: this.audioElement.networkState,
            paused: this.audioElement.paused,
            src: this.audioElement.src
        });
        
        const playPromise = this.audioElement.play();
        
        if (playPromise !== undefined) {
            playPromise
                .then(() => {
                    console.log('[BackgroundMusic] ✅ Playing successfully');
                    this.hasStarted = true;
                    this.autoplayBlocked = false;
                })
                .catch((error) => {
                    console.warn('[BackgroundMusic] ❌ Play failed:', error);
                    
                    // Try muted playback as fallback (many browsers allow muted autoplay)
                    if (error.name === 'NotAllowedError') {
                        console.log('[BackgroundMusic] Trying muted playback as fallback...');
                        const originalVolume = this.audioElement.volume;
                        this.audioElement.muted = true;
                        this.audioElement.volume = 0;
                        
                        const mutedPlayPromise = this.audioElement.play();
                        if (mutedPlayPromise !== undefined) {
                            mutedPlayPromise
                                .then(() => {
                                    console.log('[BackgroundMusic] ✅ Playing muted (will unmute after user interaction)');
                                    this.hasStarted = true;
                                    this.autoplayBlocked = true; // Still marked as blocked so we can unmute later
                                    
                                    // Unmute on user interaction
                                    const unmuteOnInteraction = () => {
                                        this.audioElement.muted = false;
                                        this.audioElement.volume = originalVolume;
                                        console.log('[BackgroundMusic] Unmuted after user interaction');
                                    };
                                    document.addEventListener('click', unmuteOnInteraction, { once: true, passive: true });
                                    document.addEventListener('touchstart', unmuteOnInteraction, { once: true, passive: true });
                                })
                                .catch((mutedError) => {
                                    console.warn('[BackgroundMusic] Even muted playback failed:', mutedError);
                                    this.autoplayBlocked = true;
                                    this.audioElement.muted = false;
                                    this.audioElement.volume = originalVolume;
                                    console.warn('[BackgroundMusic] Music will start after user interaction.');
                                });
                        }
                    } else if (error.name === 'NotSupportedError') {
                        console.error('[BackgroundMusic] Audio format not supported by browser');
                    } else {
                        console.error('[BackgroundMusic] Unknown play error:', error);
                        this.autoplayBlocked = true;
                    }
                });
        } else {
            // Fallback for older browsers
            console.log('[BackgroundMusic] Play promise not supported, using direct play');
            try {
                this.audioElement.play();
                this.hasStarted = true;
            } catch (e) {
                console.error('[BackgroundMusic] Direct play failed:', e);
                this.autoplayBlocked = true;
            }
        }
    }

    pause() {
        if (this.audioElement) {
            this.audioElement.pause();
            console.log('[BackgroundMusic] Paused');
        }
    }

    setVolume(volume) {
        this.volume = volume;
        if (this.audioElement) {
            this.audioElement.volume = volume;
            console.log('[BackgroundMusic] Volume set to:', volume);
        }
    }
    
    // Manual start method (call after user interaction)
    start() {
        if (this.hasStarted) {
            console.log('[BackgroundMusic] Already started');
            return;
        }
        
        if (this.isReady) {
            // Audio is ready, play immediately
            this.play();
        } else {
            // Audio still loading, wait for it to be ready
            console.log('[BackgroundMusic] Audio not ready yet, waiting...');
            const onReady = () => {
                if (!this.hasStarted) {
                    this.play();
                }
                this.audioElement.removeEventListener('canplay', onReady);
            };
            this.audioElement.addEventListener('canplay', onReady);
        }
    }
}

// Initialize VSL Player when DOM is ready
// Note: Session processing removed - userData should be in localStorage from quiz form
document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('.vsl-player-container');
    if (container) {
        // Get userData from localStorage (set by quiz form)
        const storedUserData = localStorage.getItem('vsl_userData');
        let userData = null;
        if (storedUserData) {
            try {
                userData = JSON.parse(storedUserData);
            } catch (e) {
                console.error('[VSLPlayer] Failed to parse stored userData:', e);
            }
        }
        
        if (userData) {
            window.vslPlayer = new VSLPlayer(userData);
        } else {
            console.error('[VSLPlayer] No userData found. Please submit the quiz form first.');
        }
    }
});
