Comment Module
==============

Stores per-client comments shown in the MunkiReport UI.

## Table Schema

* serial_number - VARCHAR(255) - Machine serial number
* section - VARCHAR(255) - Comment section
* user - VARCHAR(255) - Author username
* text - TEXT - Plain-text comment
* html - TEXT - HTML comment
* timestamp - BIGINT - Comment timestamp
