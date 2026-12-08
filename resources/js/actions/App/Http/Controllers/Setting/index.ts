import GlobalSettingController from './GlobalSettingController'
import RoleController from './RoleController'
import UserManagementController from './UserManagementController'
const Setting = {
    GlobalSettingController: Object.assign(GlobalSettingController, GlobalSettingController),
RoleController: Object.assign(RoleController, RoleController),
UserManagementController: Object.assign(UserManagementController, UserManagementController),
}

export default Setting