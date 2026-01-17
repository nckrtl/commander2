import "../css/app.css";

import _ from "lodash";
window._ = _;

import dayjs from "dayjs";
window.dayjs = dayjs;

import { useEmitter } from "@livtoff/vue3";
window.emitter = useEmitter();

import axios from "axios";
window.axios = axios;

import Enums from "./enums";
window.App = { Enums: Enums };

window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import "./echo";
