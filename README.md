## Based on the original work by Adphi, completely rewritten and optimized for Nextcloud 34 by el-choco.

**changes to /lib/Controller/OccOutput.php thx to RealKoenisch 17.12.2026**

---

# OCCWeb Terminal (Revived for Nextcloud 34+)

### A web terminal for admins to launch Nextcloud's occ commands directly from the browser.

**Good news!** This version has been completely modernized and brought back to life to work perfectly with Nextcloud 34 and newer. 

### What's new in this version:
* **Nextcloud 34 Compatibility:** The underlying `OccController` was entirely rewritten to use Nextcloud's modern Dependency Injection, bypassing the deprecated `ConsoleEvent` constraints and strictly typed arrays.
* **Independent Frontend:** Nextcloud removed the global jQuery library in NC 34. This app now includes its own local jQuery script to restore full terminal functionality without crashing the frontend.
* **Fixed CSRF & Security:** Adjusted all Ajax requests to strictly pass Nextcloud's modern strict cookie and CSRF token validation checks.

## Install
1. Place this app's folder into your Nextcloud `custom_apps/` (or `apps/`) directory. Make sure the folder is named exactly `occweb_v2`.
2. Enable the app via your real OCC command line once:
   `docker exec -it --user www-data nextcloud php occ app:enable occweb_v2`
3. You will now see the `OCCWeb` icon in your top navigation bar.

---

## ⚠️ Warnings ⚠️
- **No Interactive Commands:** The application is not a real interactive terminal and does not support commands that wait for a user prompt (like typing "yes" or "no"). 
- **Timeouts:** Because PHP handles the tasks synchronously, extremely long-running tasks on huge instances (like a full `occ files:scan`) might time out in the browser.
- **Maintenance Mode:** Do not use `occ maintenance:mode --on`. It will lock you out of the web interface!

---

# ⚠️ Deprecated ⚠️ OCCWeb terminal (Original Author Note)

### A web terminal for admins to launch Nextcloud's occ commands

![occweb](https://github.com/Adphi/OCCWeb/raw/main/appinfo/screenshot.png)


## ⚠️ Deprecated ⚠️
As nextcloudd has no native support for asynchronous operations, due to the use of php, this aplication is deprecated, and will no longer support the Nextcloud' future versions (19+). I did not find a way to implemement true support for interactive and long running occ tasks in a web terminal whitout introducing addtional dependencies (through websockets, for example), the lack of true asynchronous occ operations can lead to serious alterations of voluminous instances. 
[This issue](https://github.com/nextcloud/server/issues/16726) may give some hints on why I decided to not support this application anymore.


## Install

Place this app in **nextcloud/apps/**

## ⚠️ Warnings ⚠️

- The application is not a real interactive terminal and does not support long running tasks. 
So if your instance is pretty big, commands like `occ files:scan` will time out and fail.
- Do not use `occ maintenance:mode --on`, obvious...

## TODOs:
See [open issues](https://github.com/Adphi/occweb/issues)

# ⚠️ Deprecated ⚠️ OCCWeb terminal

### A web terminal for admins to launch Nextcloud's occ commands

![occweb](https://github.com/Adphi/OCCWeb/raw/main/appinfo/screenshot.png)


## ⚠️ Deprecated ⚠️
As nextcloudd has no native support for asynchronous operations, due to the use of php, this aplication is deprecated, and will no longer support the Nextcloud' future versions (19+). I did not find a way to implemement true support for interactive and long running occ tasks in a web terminal whitout introducing addtional dependencies (through websockets, for example), the lack of true asynchronous occ operations can lead to serious alterations of voluminous instances. 
[This issue](https://github.com/nextcloud/server/issues/16726) may give some hints on why I decided to not support this application anymore.


## Install

Place this app in **nextcloud/apps/**

## ⚠️ Warnings ⚠️

- The application is not a real interactive terminal and does not support long running tasks. 
So if your instance is pretty big, commands like `occ files:scan` will time out and fail.
- Do not use `occ maintenance:mode --on`, obvious...

## TODOs:
See [open issues](https://github.com/Adphi/occweb/issues)
