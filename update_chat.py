import re

filepath = 'c:/Users/ramad/CV_GRAM_MULIA/laravel/resources/views/home.blade.php'

with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

xdata_old = '<div x-data="{ chatOpen: false }" class="fixed bottom-6 right-6 z-[9999]">'
xdata_new = '''<div x-data="{ 
            chatOpen: false, 
            waNumber: '+6281234567890',
            messages: [
                { sender: 'bot', text: 'Halo! Terima kasih telah mengunjungi portal E-CRM CV Griya Alam Mulia. Ada yang bisa kami bantu?' }
            ],
            faqs: [
                { q: 'Bagaimana cara mendaftar akun B2B?', a: 'Untuk mendaftar, Anda bisa klik tombol <b>Ajukan Penawaran</b> atau menu <b>Daftar</b> di pojok kanan atas, lalu pilih opsi <b>Perusahaan (B2B)</b>.' },
                { q: 'Format file desain apa saja yang didukung?', a: 'Kami mendukung format desain 2D dan 3D standar industri seperti <b>PDF, DWG, DXF, IGES, dan STEP</b>.' },
                { q: 'Berapa lama proses review gambar RFQ?', a: 'Proses review engineering dan pembuatan penawaran harga (Quotation) maksimal memakan waktu <b>24 Jam kerja</b>.' }
            ],
            isTyping: false,
            askFaq(faq) {
                this.messages.push({ sender: 'user', text: faq.q });
                this.isTyping = true;
                this.scrollToBottom();
                
                setTimeout(() => {
                    this.isTyping = false;
                    this.messages.push({ 
                        sender: 'bot', 
                        text: faq.a + '<br><br><span class=\'block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500\'>Untuk bantuan lebih lanjut, hubungi WA kami: <br><strong class=\'text-blue-700\'>' + this.waNumber + '</strong></span>' 
                    });
                    this.scrollToBottom();
                }, 800);
            },
            scrollToBottom() {
                this.(() => {
                    let chatBody = document.getElementById('chatBody');
                    if (chatBody) {
                        chatBody.scrollTop = chatBody.scrollHeight;
                    }
                });
            }
        }" 
        class="fixed bottom-6 right-6 z-[9999]">'''

content = content.replace(xdata_old, xdata_new)

body_old = '''            {{-- Chat Body --}}
            <div class="p-5 space-y-3 max-h-80 overflow-y-auto bg-gray-50">
                <div class="bg-white border border-gray-200 p-4 rounded-xl text-gray-700 text-sm leading-relaxed shadow-sm">
                    Halo! Terima kasih telah mengunjungi portal E-CRM CV Griya Alam Mulia.
                </div>
                <div class="bg-white border border-gray-200 p-4 rounded-xl text-gray-700 shadow-sm">
                    <span class="font-bold text-blue-600 block mb-2 text-sm">Pertanyaan Populer (FAQ):</span>
                    <ul class="space-y-2 list-disc pl-4 text-sm text-gray-600">
                        <li>Bagaimana cara mendaftar akun B2B?</li>
                        <li>Format file desain apa saja yang didukung? (PDF & DWG)</li>
                        <li>Berapa lama proses review gambar RFQ? (Maks. 24 Jam)</li>
                    </ul>
                </div>
                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-gray-700 shadow-sm text-sm">
                    <span class="font-bold text-blue-700 block mb-1">Butuh bantuan transaksi darurat?</span>
                    Hubungi admin kami di: <strong class="block text-gray-900 mt-1">WA: +62 812-3456-7890</strong>
                </div>
            </div>'''

body_new = '''            {{-- Chat Body --}}
            <div id="chatBody" class="p-5 space-y-4 max-h-80 overflow-y-auto bg-gray-50 flex flex-col scroll-smooth">
                <template x-for="(msg, index) in messages" :key="index">
                    <div :class="msg.sender === 'user' ? 'self-end bg-blue-600 text-white rounded-br-none' : 'self-start bg-white border border-gray-200 text-gray-700 rounded-bl-none'"
                         class="max-w-[85%] p-3 rounded-2xl shadow-sm text-sm leading-relaxed"
                         x-html="msg.text">
                    </div>
                </template>
                
                <div x-show="isTyping" class="self-start bg-white border border-gray-200 text-gray-400 p-3 rounded-2xl rounded-bl-none shadow-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></span>
                </div>

                <div class="bg-blue-50/50 border border-blue-100 p-3 rounded-xl w-full mt-4">
                    <span class="font-bold text-blue-800 block mb-2 text-[11px] uppercase tracking-wider">Pertanyaan Populer (FAQ)</span>
                    <div class="space-y-2 flex flex-col items-start w-full">
                        <template x-for="(faq, i) in faqs" :key="i">
                            <button @click="askFaq(faq)" class="text-left w-full text-xs bg-white border border-blue-200 hover:border-blue-500 hover:bg-blue-50 text-blue-700 rounded-lg px-3 py-2 shadow-sm transition flex justify-between items-center gap-2">
                                <span x-text="faq.q"></span>
                                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </template>
                    </div>
                </div>
            </div>'''

content = content.replace(body_old, body_new)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(content)

print("Chat feature updated.")
