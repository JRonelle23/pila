import { createApp } from 'vue';
import LiveBoard from './components/LiveBoard.vue';
import CounterPanel from './components/CounterPanel.vue';

const el = document.getElementById('app');

if (el) {
  const mode = el.dataset.mode || 'board';
  const RootComponent = mode === 'counter' ? CounterPanel : LiveBoard;
  createApp(RootComponent).mount(el);
}
