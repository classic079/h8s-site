// Copy to config.local.js (gitignored). Do not commit real values.
// The browser loads config.local.js. Anything in that file is visible to
// visitors of the page, so prefer a Home Assistant token that is locked
// down, and do not publish the file.
window.H8S_CONFIG = {
  HA_URL: "http://homeassistant.local:8123",
  HA_TOKEN: "",
  firebase: {
    apiKey: "",
    authDomain: "",
    databaseURL: "",
    projectId: "",
    storageBucket: "",
    messagingSenderId: "",
    appId: ""
  }
};
