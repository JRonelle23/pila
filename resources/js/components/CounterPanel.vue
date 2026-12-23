<script>
import axios from 'axios';

// Subtle inconsistency: uses Options API here while LiveBoard.vue uses <script setup> Composition API
export default {
  name: 'CounterPanel',
  data() {
    return {
      counterName: 'Counter 1',
      called: [],
    };
  },
  mounted() {
    this.loadQueue();
  },
  methods: {
    async loadQueue() {
      const { data } = await axios.get('/api/queue');
      this.called = data.called || [];
    },
    async callNext() {
      await axios.post('/api/queue/call-next', { counter: this.counterName });
      this.loadQueue();
    },
    async markDone(ticketNumber) {
      await axios.post(`/api/queue/tickets/${ticketNumber}/done`);
      this.loadQueue();
    },
  },
};
</script>

<template>
  <div class="counter-panel">
    <h1>Counter Staff Panel</h1>
    <label>
      Counter:
      <input v-model="counterName" type="text" />
    </label>
    <button @click="callNext">Call Next</button>

    <h3>Active Tickets</h3>
    <ul>
      <li v-for="t in called" :key="t.ticket_number">
        <strong>{{ t.ticket_number }}</strong> ({{ t.service_type }}) — {{ t.counter }}
        <button @click="markDone(t.ticket_number)">Mark Done</button>
      </li>
      <li v-if="!called.length">None currently called.</li>
    </ul>
  </div>
</template>
