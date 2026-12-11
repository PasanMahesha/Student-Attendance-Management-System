<x-layouts.app title="Scan QR">
    <div x-data="scanner({ scanUrl: @js(route('scan.store')) })" class="mx-auto max-w-md">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Scan Student QR</h1>
            <a href="{{ route('students.index') }}" class="text-sm text-slate-500 hover:text-slate-800">Done</a>
        </div>

        <div class="overflow-hidden rounded-2xl bg-slate-900 shadow">
            <div id="qr-reader" x-ref="reader" class="w-full"></div>

            <div x-show="state === 'starting'" class="p-10 text-center text-slate-300">Opening camera…</div>
            <div x-cloak x-show="state === 'error'" class="p-8 text-center text-rose-200" x-text="cameraError"></div>
        </div>

        <p class="mt-3 text-center text-sm text-slate-500">Point the camera at the student's QR code. Attendance is marked automatically.</p>

        {{-- Result popup --}}
        <div x-cloak x-show="state === 'busy' || state === 'result'" x-transition.opacity class="fixed inset-0 z-40 flex items-end justify-center bg-slate-900/60 p-4 sm:items-center">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">
                <div x-show="state === 'busy'" class="py-6 text-slate-500">Checking…</div>

                <template x-if="state === 'result' && result">
                    <div>
                        <template x-if="result.type === 'error'">
                            <div>
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 text-2xl text-rose-600">!</div>
                                <p class="font-semibold" x-text="result.message"></p>
                                <button type="button" @click="backToCamera()" class="btn-primary mt-5 w-full">Return to camera</button>
                            </div>
                        </template>

                        <template x-if="result.type !== 'error'">
                            <div>
                                <p class="text-xl font-bold" x-text="result.student.name"></p>
                                <p class="mt-1 text-sm text-slate-500"
                                   x-text="result.already_marked ? 'Attendance was already marked today' : 'Attendance marked for today'"></p>

                                <template x-if="result.type === 'paid'">
                                    <div>
                                        <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-emerald-800">
                                            Student has purchased the monthly card for <span x-text="result.month"></span>.
                                        </div>
                                        <button type="button" @click="backToCamera()" class="btn-primary mt-5 w-full">Return to camera</button>
                                    </div>
                                </template>

                                <template x-if="result.type === 'unpaid'">
                                    <div>
                                        <div class="mt-4 rounded-xl bg-rose-50 p-4 text-rose-800">
                                            Student has not purchased the monthly card for <span x-text="result.month"></span>.
                                        </div>
                                        <div class="mt-5 flex gap-3">
                                            <button type="button" @click="payNow()" class="btn-primary flex-1">Pay Now</button>
                                            <button type="button" @click="backToCamera()" class="btn-secondary flex-1">Ignore</button>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="result.type === 'paid-now'">
                                    <div>
                                        <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-emerald-800">
                                            <span x-text="result.message"></span> Emails sent to the student and super admin.
                                        </div>
                                        <button type="button" @click="backToCamera()" class="btn-primary mt-5 w-full">Return to camera</button>
                                    </div>
                                </template>

                                <a :href="result.student.url" class="mt-3 inline-block text-sm text-slate-500 hover:underline">Open profile</a>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-layouts.app>
