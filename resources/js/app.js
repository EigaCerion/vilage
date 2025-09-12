
import Alpine from 'alpinejs';
import navbar from './navbar.js'

window.Alpine = Alpine

Alpine.data('navbar', navbar)

Alpine.start()

import 'bootstrap';