<template>

  <!-- Instruction -->
  <div class="min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

      <!-- Step Indicator -->
      <div class="flex items-center justify-between mb-8">
        <div v-for="n in 3" :key="n" class="flex-1 flex items-center">
          <div
            :class="[
              'w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold',
              step >= n ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500'
            ]"
          >
            {{ n }}
          </div>
          <div
            v-if="n !== 3"
            :class="[
              'flex-1 h-1 mx-2 rounded',
              step > n ? 'bg-blue-600' : 'bg-slate-200'
            ]"
          />
        </div>
      </div>

      <h2 class="text-2xl font-semibold mb-2">Create your account</h2>

    <div class="mb-4 text-sm text-slate-600 font-medium min-h-[1.5rem]">
      {{ instructionText }}
      
      <span
          class="ml-0.5"
          :class="instructionText.length === fullInstructions[step].length
            ? 'opacity-50'
            : 'animate-pulse font-bold'"
        >
        |
    </span>
    </div>
      <p class="text-sm text-slate-500 mb-6">Step {{ step }} of 3</p>

      <!-- STEP 1 -->
      <div v-if="step === 1" class="space-y-4">
        <div>
          <input
            v-model="form.firstName"
            class="w-full rounded-lg border px-4 py-3"
            placeholder="First name"
          />
          <p v-if="errors.firstName" class="text-sm text-red-600 mt-1">
            {{ errors.firstName }}
          </p>
        </div>

        <div>
          <input
            v-model="form.lastName"
            class="w-full rounded-lg border px-4 py-3"
            placeholder="Last name"
          />
          <p v-if="errors.lastName" class="text-sm text-red-600 mt-1">
            {{ errors.lastName }}
          </p>
        </div>

        <button
          @click="nextStep"
          :disabled="!isStep1Valid"
          class="w-full py-3 rounded-lg text-white transition"
          :class="isStep1Valid
            ? 'bg-blue-600 hover:bg-blue-700'
            : 'bg-slate-300 cursor-not-allowed'"
        >
          Next →
        </button>
      </div>

      <!-- STEP 2 -->
      <div v-if="step === 2" class="space-y-4">

        <!-- Price (auto-typing) -->
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">
            Price
          </label>

          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">
              ₹
            </span>

            <input
              :value="typedPrice"
              readonly
              class="w-full pl-7 pr-3 py-2 rounded-md border bg-slate-100 text-slate-700 text-sm"
            />

            <!-- cursor -->
            <span
              v-if="priceTyping"
              class="absolute right-3 top-1/2 -translate-y-1/2 animate-pulse text-slate-500"
            >
              |
            </span>
          </div>

          <p class="text-xs text-slate-500 mt-1">
            Fixed plan price
          </p>
        </div>
        <div>
          <input
            v-model="form.email"
            type="email"
            class="w-full rounded-lg border px-4 py-3"
            placeholder="Email address"
          />
          <p v-if="errors.email" class="text-sm text-red-600 mt-1">
            {{ errors.email }}
          </p>
        </div>

        <div>
          <input
            v-model="form.password"
            type="password"
            class="w-full rounded-lg border px-4 py-3"
            placeholder="Password (min 6 chars)"
          />
          <p v-if="errors.password" class="text-sm text-red-600 mt-1">
            {{ errors.password }}
          </p>
        </div>

        <div class="flex gap-3">
          <button @click="prevStep" class="flex-1 border py-3 rounded-lg">
            ← Back
          </button>

          <button
            @click="nextStep"
            :disabled="!isStep2Valid"
            class="flex-1 py-3 rounded-lg text-white transition"
            :class="isStep2Valid
              ? 'bg-blue-600 hover:bg-blue-700'
              : 'bg-slate-300 cursor-not-allowed'"
          >
            Next →
          </button>
        </div>
      </div>

      <!-- STEP 3 -->
      <div v-if="step === 3" class="space-y-4 text-center">
        <p class="text-lg font-medium">🎉 Ready to create account</p>

        <ul class="text-sm text-slate-600 text-left space-y-1">
          <li><strong>Name:</strong> {{ form.firstName }} {{ form.lastName }}</li>
          <li><strong>Email:</strong> {{ form.email }}</li>
        </ul>

        <button class="w-full bg-green-600 text-white py-3 rounded-lg">
          Create Account
        </button>

        <button @click="prevStep" class="w-full text-sm text-slate-500 mt-2">
          ← Back
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>




import { ref, computed, watch, onMounted } from 'vue'
const step = ref(1)

const form = ref({
  firstName: '',
  lastName: '',
  email: '',
  password: '',
})

const typedPrice = ref('')
const priceTyping = ref(false)

const errors = ref({})

const validateStep1 = () => {
  errors.value = {}
  if (!form.value.firstName) errors.value.firstName = 'First name is required'
  if (!form.value.lastName) errors.value.lastName = 'Last name is required'
  return Object.keys(errors.value).length === 0
}

const typePrice = (value) => {
  typedPrice.value = ''
  priceTyping.value = true

  const text = String(value)
  let index = 0

  const interval = setInterval(() => {
    typedPrice.value += text[index]
    index++

    if (index === text.length) {
      clearInterval(interval)
      priceTyping.value = false
      form.value.price = value // store final value
    }
  }, 200) // typing speed (match instruction)
}

const validateStep2 = () => {
  errors.value = {}
  if (!form.value.email) {
    errors.value.email = 'Email is required'
  } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
    errors.value.email = 'Invalid email address'
  }

  if (!form.value.password) {
    errors.value.password = 'Password is required'
  } else if (form.value.password.length < 6) {
    errors.value.password = 'Password must be at least 6 characters'
  }

  return Object.keys(errors.value).length === 0
}

const isStep1Valid = computed(() =>
  form.value.firstName && form.value.lastName
)

const isStep2Valid = computed(() =>
  form.value.email && form.value.password.length >= 6
)

const nextStep = () => {
  if (step.value === 1 && validateStep1()) step.value++
  else if (step.value === 2 && validateStep2()) step.value++
}

const prevStep = () => {
  errors.value = {}
  if (step.value > 1) step.value--
}




const fullInstructions = {
  1: 'Please fill all fields to continue',
  2: 'Use a valid email and a strong password',
  3: 'Confirm details and create your account',
}

const instructionText = ref('')
let typingInterval = null

const typeInstruction = (text) => {
  clearInterval(typingInterval)
  instructionText.value = ''
  let index = 0

  typingInterval = setInterval(() => {
    instructionText.value += text[index]
    index++
    if (index === text.length) {
      clearInterval(typingInterval)
    }
  }, 200) // typing speed
}

onMounted(() => {
  typeInstruction(fullInstructions[1])
})

watch(step, (newStep) => {
  typeInstruction(fullInstructions[newStep])
  if (newStep === 2) {
    typePrice(1000)
  }
  })


</script>