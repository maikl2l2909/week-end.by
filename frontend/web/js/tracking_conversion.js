/* <![CDATA[ */
$(document).ready(function() {
    /* <![CDATA[ */
    goog_snippet_vars = function() {
        var w = window;
        w.google_conversion_id = 863605829;
        w.google_conversion_label = "T8VmCN6B0nIQxajmmwM";
        w.google_remarketing_only = false;
    }
    // DO NOT CHANGE THE CODE BELOW.
    goog_report_conversion = function(url) {
        goog_snippet_vars();
        window.google_conversion_format = "3";
        var opt = new Object();
        /*opt.onload_callback = function() {
            if (typeof(url) != 'undefined') {
                window.location = url;
            }
        }*/
        var conv_handler = window['google_trackConversion'];
        if (typeof(conv_handler) == 'function') {
            conv_handler(opt);
        }
    }

    /* Для конверсий после подтверждения смс кода*/
    goog_snippet_vars_sms_confirmed = function() {
        var w = window;
        w.google_conversion_id = 863605829;
        w.google_conversion_label = "HtpuCM2Z5HIQxajmmwM";
        w.google_remarketing_only = false;
    }
    // DO NOT CHANGE THE CODE BELOW.
    goog_report_conversion_sms_confirmed = function(url) {
        goog_snippet_vars_sms_confirmed();
        window.google_conversion_format = "3";
        var opt = new Object();
        /*opt.onload_callback = function() {
            if (typeof(url) != 'undefined') {
                window.location = url;
            }
        }*/
        var conv_handler = window['google_trackConversion'];
        if (typeof(conv_handler) == 'function') {
            conv_handler(opt);
        }
    }

});

