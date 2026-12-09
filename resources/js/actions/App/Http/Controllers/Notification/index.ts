import NotificationController from './NotificationController'
import SentNotificationController from './SentNotificationController'
import NotificationCenterController from './NotificationCenterController'
const Notification = {
    NotificationController: Object.assign(NotificationController, NotificationController),
SentNotificationController: Object.assign(SentNotificationController, SentNotificationController),
NotificationCenterController: Object.assign(NotificationCenterController, NotificationCenterController),
}

export default Notification