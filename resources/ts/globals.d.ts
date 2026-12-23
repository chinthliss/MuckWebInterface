// This line allows other code to know the Vite global types are available
/// <reference types="vite/client" />

import MwiWebsocket from "muckwebinterface-websocket";
import {AxiosStatic} from "axios";
import type * as Bootstrap from "bootstrap";

declare global {

    // These declarations are so we can set intended globals on Window.
    interface Window {
        bootstrap: typeof Bootstrap;
        axios: AxiosStatic;
        mwiWebsocket: typeof MwiWebsocket;
    }

    // Bootstrap declares itself as a global
    // var bootstrap: typeof Bootstrap;

    var axios: AxiosStatic;

    var mwiWebsocket: typeof MwiWebsocket;
}

export {};

