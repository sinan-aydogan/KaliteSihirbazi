import GlobalSettingController from './GlobalSettingController'
import RoleController from './RoleController'
import UserManagementController from './UserManagementController'
import AuditTrailController from './AuditTrailController'
const Setting = {
    GlobalSettingController: Object.assign(GlobalSettingController, GlobalSettingController),
RoleController: Object.assign(RoleController, RoleController),
UserManagementController: Object.assign(UserManagementController, UserManagementController),
AuditTrailController: Object.assign(AuditTrailController, AuditTrailController),
}

export default Setting