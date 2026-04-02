import './bootstrap';
import { createApp } from 'vue';
import DashboardStats from './components/DashboardStats.vue';
import EmployeeDirectory from './components/EmployeeDirectory.vue';
import DepartmentList from './components/DepartmentList.vue';
import UserAccountsTable from './components/UserAccountsTable.vue';
import MessageCenter from './components/MessageCenter.vue';
import SidebarController from './components/SidebarController.vue';
import FlashAlert from './components/FlashAlert.vue';

const registry = {
    'dashboard-stats': DashboardStats,
    'employee-directory': EmployeeDirectory,
    'department-list': DepartmentList,
    'user-accounts-table': UserAccountsTable,
    'message-center': MessageCenter,
    'sidebar-controller': SidebarController,
    'flash-alert': FlashAlert,
};

document.querySelectorAll('[data-vue-component]').forEach((element) => {
    const component = registry[element.dataset.vueComponent];

    if (! component) {
        return;
    }

    const props = element.dataset.props ? JSON.parse(element.dataset.props) : {};

    createApp(component, props).mount(element);
});