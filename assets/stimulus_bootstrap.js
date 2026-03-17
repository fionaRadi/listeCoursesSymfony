import { startStimulusApp } from '@symfony/stimulus-bridge';

// Démarre Stimulus et charge automatiquement les controllers
export const app = startStimulusApp(require.context(
    './controllers',
    true,
    /\.js$/
));
