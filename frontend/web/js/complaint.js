var complaintButton = '#complaints-modal button[data-business-id]';
var complaintModalTitle = '#complaints-modal .modal-title';
var complaintModalMessage = '#complaints-modal .modal-body';
var complaintCookieName = 'complaint' + $(complaintButton).data('business-id');
var complaintCookieValue = 1;

function showReportDone(title, message)
{
    $(title).html('Спасибо');
    $(message).html('Благодарим вас за то, что сообщили об этом объявлении.');
}

function sendComplaintReport(button)
{
    return $.ajax({
        type: 'POST',
        url: '/complaint/create',
        dataType: 'json',
        data: {
            business_id: $(button).data('business-id'),
            report_type: $(button).data('report-type')
        }
    });
}

$(document).ready(function ()
{
    if (Cookies.get(complaintCookieName) != complaintCookieValue) {
        $(complaintButton).click(function () {
            showReportDone(complaintModalTitle, complaintModalMessage);
            Cookies.set(complaintCookieName, complaintCookieValue);
            sendComplaintReport( $(this) );
        });
    } else {
        showReportDone(complaintModalTitle, complaintModalMessage);
    }
});
