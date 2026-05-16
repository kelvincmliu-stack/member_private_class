import { reactive } from 'vue';

export const xhr = new XMLHttpRequest();
export const xhr_param = reactive({
    jwtoken: '',
});
export const BASE_URL = 'https://leads.worldfamily.com.hk/member_private_class/';

export function get(url) {
    return new Promise(resolve => {
        xhr.onload = function () {
            if (this.status >= 200 && this.status < 300) {
                resolve(xhr.response);
            } else {
                resolve(this.status);
            }
        };
        xhr.onerror = function () {
            resolve(this.status);
        };
        xhr.open('get', url);
        if (xhr_param.jwtoken != '') {
            xhr.setRequestHeader('Authorization', 'Bearer ' + xhr_param.jwtoken);
        }
        xhr.send();
    });
}

export function post(url, param) {
    return new Promise(resolve => {
        xhr.onload = function () {
            if (this.status >= 200 && this.status < 300) {
                resolve(xhr.response);
            } else {
                resolve(this.status);
            }
        };
        xhr.onerror = function () {
            resolve(this.status);
        };
        xhr.open('post', url);
        if (xhr_param.jwtoken != '') {
            xhr.setRequestHeader('Authorization', 'Bearer ' + xhr_param.jwtoken);
        }
        //xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.send(param);
    });
}

export const parseUrlToArray = url => {
    const urlObject = new URL(url);

    return [
        urlObject.protocol, // e.g., 'http:'
        urlObject.hostname, // e.g., 'localhost'
        urlObject.port, // e.g., '5173'
        urlObject.pathname, // e.g., '/bbshow2025/'
        urlObject.search, // e.g., '?sc=INIA2501CPP6'
    ];
};
