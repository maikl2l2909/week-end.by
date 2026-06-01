/**
 * Created by hilbr on 06.10.2017.
 */
/* push-уведомление */
$(document).ready(function () {

        function notifyMe() {
            var notification = new Notification("Заказы столиков", {
                tag: "ache-mail",
                body: "Добавлено новое бронирование",
                icon: "/img/anonymous.jpg"
            });
        }

        function notifSet() {
            if (!("Notification" in window))
                alert("Ваш браузер не поддерживает уведомления.");
            else if (Notification.permission === "granted")
                notifyMe();
            else if (Notification.permission !== "denied") {
                Notification.requestPermission(function (permission) {
                    if (!('permission' in Notification))
                        Notification.permission = permission;
                    if (permission === "granted")
                        notifyMe();
                });
            }
        }
       notifSet();
    });
