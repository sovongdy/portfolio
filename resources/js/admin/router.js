import { createRouter, createWebHistory } from 'vue-router';
import Dashboard from './views/Dashboard.vue';
import ProfileEdit from './views/ProfileEdit.vue';
import TimelineEdit from './views/TimelineEdit.vue';
import PostsEdit from './views/PostsEdit.vue';
import AchievementsEdit from './views/AchievementsEdit.vue';
import UsersEdit from './views/UsersEdit.vue';

const routes = [
    { path: '/', name: 'dashboard', component: Dashboard },
    { path: '/profile', name: 'profile', component: ProfileEdit },
    { path: '/timeline', name: 'timeline', component: TimelineEdit },
    { path: '/posts', name: 'posts', component: PostsEdit },
    { path: '/achievement', name: 'achievement', component: AchievementsEdit },
    { path: '/achivement', redirect: '/achievement' },
    { path: '/users', name: 'users', component: UsersEdit },
];

export default createRouter({
    history: createWebHistory('/admin'),
    routes,
});
