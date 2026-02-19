<?php

function print_dynamic_variable($var): string
{
    $dynamic = [

        'disclaimer_title_en' => 'DISCLAIMER',
        'disclaimer_text_en' => '
                AstroVeo connects visitors with astrology partners and may also provide its own astrology-related products and services. AstroVeo operates solely as a facilitator, providing users with entertainment-based astrology and horoscope experiences. We do not own, operate, or guarantee any services, readings, or offers provided by our third-party partners. Any purchase or engagement is strictly between the user and the identified provider. For any questions about your reading, please contact the provider directly.
                <br><br>
                The information provided should not be considered psychological, medical, financial, real estate, legal, or other professional advice, and must not be used as a basis for decision-making under any circumstance. All content is for entertainment purposes only, whether free or paid.
                <br><br>
                Testimonials, reviews, and user comments represent individual opinions and experiences and do not guarantee similar results for others. Please review our terms and conditions for more information.
        ',

        'disclaimer_title_es' => 'DESCARGO DE RESPONSABILIDAD',
        'disclaimer_text_es' => '
                AstroVeo conecta a los visitantes con socios de astrología y también puede proporcionar sus propios productos y servicios relacionados con la astrología. AstroVeo opera únicamente como un facilitador, proporcionando a los usuarios experiencias de astrología y horóscopos con fines de entretenimiento. No poseemos, operamos ni garantizamos ningún servicio, lectura u oferta proporcionada por nuestros socios terceros. Cualquier compra o interacción es estrictamente entre el usuario y el proveedor identificado. Para cualquier consulta sobre su lectura, comuníquese directamente con el proveedor.
                <br><br>
                La información proporcionada no debe considerarse asesoramiento psicológico, médico, financiero, inmobiliario, legal ni de ningún otro tipo profesional, y no debe utilizarse como base para la toma de decisiones bajo ninguna circunstancia. Todo el contenido es únicamente para fines de entretenimiento, ya sea gratuito o pagado.
                <br><br>
                Los testimonios, reseñas y comentarios de usuarios representan opiniones y experiencias individuales, y no garantizan resultados similares para otros. Por favor, revise nuestros términos y condiciones para obtener más información.
        ',

        'disclaimer_title_nl' => 'DISCLAIMER',
        'disclaimer_text_nl' => '
                AstroVeo brengt bezoekers in contact met astrologiepartners en kan daarnaast ook eigen astrologiegerelateerde producten en diensten leveren. AstroVeo fungeert uitsluitend als bemiddelaar en biedt gebruikers astrologie- en horoscoopervaringen voor entertainmentdoeleinden. Wij bezitten, beheren of garanderen geen enkele dienst, lezing of aanbieding van onze externe partners. Aankopen of interacties zijn uitsluitend tussen de gebruiker en de aangewezen aanbieder. Voor vragen over je lezing, neem rechtstreeks contact op met de aanbieder.
                <br><br>
                De verstrekte informatie mag niet worden beschouwd als psychologisch, medisch, financieel, vastgoed-, juridisch of ander professioneel advies en mag onder geen enkele omstandigheid als basis voor besluitvorming worden gebruikt. Alle inhoud is uitsluitend bedoeld voor entertainment, zowel gratis als betaald.
                <br><br>
                Getuigenissen, recensies en gebruikersreacties vertegenwoordigen individuele meningen en ervaringen en garanderen geen vergelijkbare resultaten voor anderen. Raadpleeg onze algemene voorwaarden voor meer informatie.


        ',

        'disclaimer_title_pt' => 'ISENÇÃO DE RESPONSABILIDADE',
        'disclaimer_text_pt' => '
                AstroVeo conecta visitantes com parceiros de astrologia e pode igualmente disponibilizar os seus próprios produtos e serviços relacionados com a astrologia. A AstroVeo atua exclusivamente como facilitadora, oferecendo aos usuários experiências de astrologia e horóscopos com fins de entretenimento. Não possuímos, operamos ou garantimos quaisquer serviços, leituras ou ofertas fornecidas por nossos parceiros terceirizados. Qualquer compra ou envolvimento é estritamente entre o usuário e o fornecedor identificado. Para dúvidas sobre sua leitura, entre em contato diretamente com o fornecedor.
                <br><br>
                As informações fornecidas não devem ser consideradas aconselhamento psicológico, médico, financeiro, imobiliário, jurídico ou de qualquer outra natureza profissional, e não devem ser usadas como base para a tomada de decisões sob nenhuma circunstância. Todo o conteúdo é apenas para fins de entretenimento, seja gratuito ou pago.
                <br><br>
                Depoimentos, avaliações e comentários de usuários representam opiniões e experiências individuais e não garantem resultados semelhantes para outras pessoas. Por favor, consulte nossos termos e condições para mais informações.


        ',

        'disclaimer_title_fr' => 'AVERTISSEMENT',
        'disclaimer_text_fr' => "
                AstroVeo met en relation les visiteurs avec des partenaires en astrologie et peut également fournir ses propres produits et services liés à l’astrologie. AstroVeo agit uniquement en tant qu’intermédiaire, offrant aux utilisateurs des expériences astrologiques et horoscopiques à des fins de divertissement. Nous ne possédons, n’exploitons ni ne garantissons aucun service, lecture ou offre fournie par nos partenaires tiers. Tout achat ou engagement se fait strictement entre l’utilisateur et le prestataire identifié. Pour toute question concernant votre lecture, veuillez contacter directement le prestataire.
                <br><br>
                Les informations fournies ne doivent pas être considérées comme des conseils psychologiques, médicaux, financiers, immobiliers, juridiques ou autres conseils professionnels, et ne doivent en aucun cas servir de base à une prise de décision. Tout le contenu est uniquement à des fins de divertissement, qu’il soit gratuit ou payant.
                <br><br>
                Les témoignages, avis et commentaires des utilisateurs représentent des opinions et expériences individuelles et ne garantissent pas les mêmes résultats pour d'autres. Veuillez consulter nos conditions générales pour plus d’informations.
        ",

        'disclaimer_title_de' => 'HAFTUNGSAUSSCHLUSS',
        'disclaimer_text_de' => '
                AstroVeo verbindet Besucher mit Astrologiepartnern und kann zudem eigene astrologiebezogene Produkte und Dienstleistungen bereitstellen. AstroVeo fungiert ausschließlich als Vermittler und bietet den Nutzern astrologische und horoskopbezogene Erlebnisse zu Unterhaltungszwecken. Wir besitzen, betreiben oder garantieren keine Dienstleistungen, Lesungen oder Angebote, die von unseren Drittanbietern bereitgestellt werden. Jeder Kauf oder jede Interaktion erfolgt ausschließlich zwischen dem Nutzer und dem jeweiligen Anbieter. Bei Fragen zu Ihrer Lesung wenden Sie sich bitte direkt an den Anbieter.
                <br><br>
                Die bereitgestellten Informationen stellen keine psychologische, medizinische, finanzielle, immobilienbezogene, rechtliche oder sonstige professionelle Beratung dar und dürfen unter keinen Umständen als Entscheidungsgrundlage verwendet werden. Alle Inhalte dienen ausschließlich Unterhaltungszwecken, unabhängig davon, ob sie kostenlos oder kostenpflichtig sind.
                <br><br>
                Erfahrungsberichte, Bewertungen und Nutzerkommentare spiegeln individuelle Meinungen und Erlebnisse wider und garantieren keine ähnlichen Ergebnisse für andere. Bitte lesen Sie unsere allgemeinen Geschäftsbedingungen für weitere Informationen.
        ',
        'disclaimer_title_it' => 'DICHIARAZIONE DI NON RESPONSABILITÀ',
        'disclaimer_text_it' => '
                AstroVeo mette in contatto i visitatori con partner astrologici e può inoltre fornire propri prodotti e servizi legati all’astrologia. AstroVeo opera esclusivamente come facilitatore, offrendo agli utenti esperienze astrologiche e oroscopiche a scopo di intrattenimento. Non possediamo, gestiamo o garantiamo alcun servizio, lettura o offerta fornita dai nostri partner terzi. Qualsiasi acquisto o interazione è strettamente tra l’utente e il fornitore indicato. Per domande relative alla tua lettura, contatta direttamente il fornitore.
                <br><br>
                Le informazioni fornite non devono essere considerate consigli psicologici, medici, finanziari, immobiliari, legali o di altro tipo professionale e non devono in alcun caso essere utilizzate come base per prendere decisioni. Tutti i contenuti sono esclusivamente a scopo di intrattenimento, sia gratuiti che a pagamento.
                <br><br>
                Testimonianze, recensioni e commenti degli utenti rappresentano opinioni ed esperienze individuali e non garantiscono risultati simili per altri. Ti invitiamo a consultare i nostri termini e condizioni per ulteriori informazioni.
        ',

        'disclaimer_title_pl' => 'ZRZECZENIE SIĘ ODPOWIEDZIALNOŚCI',
        'disclaimer_text_pl' => '
                AstroVeo łączy odwiedzających z partnerami astrologicznymi oraz może również świadczyć własne produkty i usługi związane z astrologią. AstroVeo działa wyłącznie jako pośrednik, oferując użytkownikom doświadczenia astrologiczne i horoskopowe wyłącznie w celach rozrywkowych. Nie jesteśmy właścicielem, operatorem ani gwarantem żadnych usług, odczytów czy ofert dostarczanych przez naszych partnerów zewnętrznych. Wszelkie zakupy lub interakcje odbywają się wyłącznie pomiędzy użytkownikiem a wskazanym dostawcą. W przypadku pytań dotyczących Twojego odczytu skontaktuj się bezpośrednio z dostawcą.
                <br><br>
                Informacje te nie powinny być traktowane jako porady psychologiczne, medyczne, finansowe, dotyczące nieruchomości, prawne ani inne porady zawodowe i nie mogą stanowić podstawy do podejmowania decyzji w żadnych okolicznościach. Cała zawartość ma charakter wyłącznie rozrywkowy, zarówno bezpłatna, jak i płatna.
                <br><br>
                Opinie, recenzje i komentarze użytkowników odzwierciedlają indywidualne opinie i doświadczenia i nie gwarantują podobnych wyników u innych osób. Prosimy o zapoznanie się z naszym regulaminem, aby uzyskać więcej informacji.            
        ',

        'address' => '',

        'address' => '',

        'terms_address' => '
                    Harvest Direct Ltd,   SYRIUS SARL, STONAGE SARL, ESOSTAR SARL,  DRYVA LIMITED, Karma Corporation a.s., Kandinsky and Partners,  Mediaweb ltd,  Sesam Ltd, GBPL CONSULTING, Nexa Digital Solutions LLC, Quality Online Services LLC, COSMOSPACE, JED Direct Limited, Astrolia for Digital-G and All American Advertising DMCC.',

        'updated_date' => '29th December 2025.',

    ];
    return $dynamic[$var];
}


function getDynamicVariables($var): string
{
    $variables = [
        "gtm_screen_zodiac_class" => "gtm-screen-zodiac",
        "gtm_screen_gender_class" => "gtm-screen-gender",
        "gtm_screen_dob_class" => "gtm-screen-birthdate",
        "gtm_screen_birthtime_option_class" => "",
        "gtm_screen_birthtime_selection_class" => "gtm-screen-birthtime",
        "gtm_screen_pob_class" => "gtm-screen-city",
        "gtm_screen_concern_class" => "gtm-screen-concern",
        "gtm_screen_name_class" => "gtm-screen-name",
        "gtm_screen_email_class" => "gtm-screen-email",
        "gtm_screen_pending_class" => "gtm-screen-pending",
        "gtm_screen_thank_you_class" => "gtm-screen-thankyou gtm_ap_screen_thank_you", 
        "gtm_screen_consent_class" => "gtm-screen-consent",
        "gtm_screen_msisdn_class" => "gtm_ap_screen_msisdn",
        "gtm_email_id" => "gtm_ap_email",
        "gtm_firstname_id" => "gtm_ap_firstname",
        "gtm_lastname_id" => "gtm_ap_lastname",
        "gtm_city_id" => "gtm_ap_city",
        "gtm_dob_day_id" => "gtm_ap_dob_day",
        "gtm_dob_month_id" => "gtp_ap_dob_month",
        "gtm_dob_year_id" => "gtm_ap_dob_year",
        "gtm_country_id" => "gtm_ap_country ",
        "gtm_click_zodiac_class" => "gtm-click-zodiac",
        "gtm_click_birthdate_class" => "gtm-click-birthdate", 
        "gtm_click_gender_class" => "gtm-click-gender", 
        "gtm_click_birthtime_class" => "gtm-click-birthtime", 
        "gtm_click_city_class" => "gtm-click-city", 
        "gtm_click_name_class" => "gtm-click-name", 
        "gtm_click_concern_class" => "gtm-click-concern", 
        "gtm_click_email_class" => "gtm-click-email", 
        "gtm_click_consent_class" => "gtm-click-consent", 
        "gtm_click_terms_class" => "gtm-click-terms", 
        "gtm_click_privacy_class" => "gtm-click-privacy", 
    ];
    return $variables[$var];
}

function getOrdinalSuffix($day, $language = 'en') {
    switch ($language) {
        case 'en': // English
            if (!in_array(($day % 100), [11, 12, 13])) {
                switch ($day % 10) {
                    case 1: return "st";
                    case 2: return "nd";
                    case 3: return "rd";
                }
            }
            return "th";

        case 'fr': // French
            return $day == 1 ? "er" : ""; // Only "1er" is used, others have no suffix

        case 'de': // German
            return "."; // German uses a dot after the number, e.g., 5.

        case 'es': // Spanish
            return ""; // Spanish typically does not use ordinal suffixes

        case 'pt': // Portuguese
            return "º"; // Portuguese uses º (e.g., 1º, 2º)

        default:
            return ""; // Default case if the language is not supported
    }
}
