<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const snapshot = ref({ waiting: [], called: [], done: [] });
const lastTicket = ref(null);
let pollTimer = null;

async function fetchQueue() {
  // Intentional gap: no try/catch error banner if API request fails
  const { data } = await axios.get('/api/queue');
  snapshot.value = data;
}

async function getTicket(serviceType) {
  const { data } = await axios.post('/api/queue/tickets', { service_type: serviceType });
  lastTicket.value = data.ticket_number;
  await fetchQueue();
}

onMounted(() => {
  fetchQueue();
  pollTimer = setInterval(fetchQueue, 5000);
});

onUnmounted(() => {
  if (pollTimer) clearInterval(pollTimer);
});
</script>

<template>
  <div class="queue-board">
    <h1>QueueDesk Live Board</h1>

    <section class="kiosk">
      <h3>Get a Ticket</h3>
      <button @click="getTicket('general')">General</button>
      <button @click="getTicket('priority')">Priority</button>
      <button @click="getTicket('billing')">Billing</button>
      <p v-if="lastTicket">Your ticket: <strong>{{ lastTicket }}</strong></p>
    </section>

    <section class="panels">
      <div>
        <h3>Now Serving</h3>
        <ul>
          <li v-for="t in snapshot.called" :key="t.ticket_number">
            <strong>{{ t.ticket_number }}</strong> — {{ t.counter }}
          </li>
          <li v-if="!snapshot.called.length">No active tickets</li>
        </ul>
      </div>

      <div>
        <h3>Waiting ({{ snapshot.waiting.length }})</h3>
        <ul>
          <li v-for="t in snapshot.waiting" :key="t.ticket_number">
            {{ t.ticket_number }} ({{ t.service_type }})
          </li>
          <li v-if="!snapshot.waiting.length">Queue is empty</li>
        </ul>
      </div>
    </section>
  </div>
</template>
