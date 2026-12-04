import './bootstrap.js';
import * as Turbo from '@hotwired/turbo';

// Navigation classique (pages complètes) ; Turbo est utilisé pour les « frames »
// (filtres instantanés, classement en direct) sans rechargement de page.
Turbo.session.drive = false;
