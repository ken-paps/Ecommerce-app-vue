<template>
  <Head title="Contact" />

  <GuestLayout>
    <main :class="{ 'bg-white': !$page.props.auth.user }">
      <div class="max-w-7xl mx-auto py-16 px-6 sm:py-24 sm:px-8">
        <div class="gap-12 justify-between lg:flex">
          <div class="max-w-lg space-y-3">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Let us know how we can help</h1>
            <p>We’re here to help and answer any question you might have, We look forward to hearing from you! Please fill out the form, or use the contact information below.</p>
            <div>
              <ul class="mt-6 flex flex-wrap gap-x-10 gap-y-6 items-center">
                <li class="flex items-center gap-x-3">
                  <div class="flex-none text-gray-400">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                  </div>
                  <p>
                    <a href="javascript:void(0)" class="hover:text-indigo-500">contact@email.com</a>
                  </p>
                </li>

                <li class="flex items-center gap-x-3">
                  <div class="flex-none text-gray-400">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                  </div>
                  <p>+(254) 123-456-789</p>
                </li>
              </ul>
            </div>
          </div>
          <div class="flex-1 sm:max-w-lg lg:max-w-md">
            <form @submit.prevent="submit" class="space-y-5">
              <div>
                <label class="block font-medium text-sm text-slate-700" for="nameInput"> Your full name </label>
                <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block mt-1 w-full sm:text-sm" v-model="form.name" id="nameInput" type="text" />
                <InputError class="mt-2" :message="form.errors.name" />
              </div>
              <div>
                <label class="block font-medium text-sm text-slate-700" for="emailInput"> Email address </label>
                <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block mt-1 w-full sm:text-sm" v-model="form.email" id="emailInput" type="email" />
                <InputError class="mt-2" :message="form.errors.email" />
              </div>
              <div>
                <label class="block font-medium text-sm text-slate-700" for="phoneInput"> Phone number </label>
                <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block mt-1 w-full sm:text-sm" v-model="form.phone" id="phoneInput" type="text" />
                <InputError class="mt-2" :message="form.errors.phone" />
              </div>
              <div>
                <label class="block font-medium text-sm text-slate-700" for="messageInput"> Message </label>
                <textarea class="appearance-none border border-slate-300 rounded-md shadow-sm disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block mt-1 w-full sm:text-sm" v-model="form.message" id="messageInput" rows="4"> </textarea>
                <InputError class="mt-2" :message="form.errors.message" />
              </div>
              <div>
                <PrimaryButton class="w-full justify-center">Send message</PrimaryButton>
              </div>
            </form>

            <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0" leave-active-class="transition ease-in-out" leave-to-class="opacity-0" class="-mb-9 mt-4">
              <p v-if="form.recentlySuccessful" class="text-sm text-green-600">Message sent successfully.</p>
            </Transition>
          </div>
        </div>
      </div>
    </main>
  </GuestLayout>
</template>

<script setup>
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { Transition } from 'vue'

const form = useForm({
  name: '',
  email: '',
  phone: '',
  message: '',
})

const submit = () => {
  form.post(route('contact.submit'), {
    onSuccess: () => form.reset(),
    preserveScroll: true,
  })
}
</script>
