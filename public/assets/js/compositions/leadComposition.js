function useLeadComposition() {

    async function sendLead(data) {
        const response = await $.ajax({
            type: 'POST',
            url: $("#nameForm").attr("action"),
            cache: false,
            data: data,
            processData: false,
            dataType: "json",
        });
        return response;
    }

    async function getLeadStatus(uuid) {
        const response = await $.ajax({
            method: 'GET',
            url: `/checkStatus/${uuid}`,
            dataType: "json",
        });

        return response;
    }

    return {
        sendLead,
        getLeadStatus
    };
}