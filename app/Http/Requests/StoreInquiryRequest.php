<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    /**
     * Izinkan seluruh pengunjung publik mengirimkan formulir kontak
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi ketat di sisi server (Server-Side Rules)
     */
    public function rules(): array
    {
        return [
            'sender_name'  => ['required', 'string', 'min:3', 'max:120'],
            'sender_email' => ['required', 'email:rfc,dns', 'max:150'],
            'phone_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'subject'      => ['required', 'string', 'min:5', 'max:200'],
            'message'      => ['required', 'string', 'min:15', 'max:2000'],
            'website_trap' => ['nullable', 'max:0'],
        ];
    }

    /**
     * Kustomisasi pesan kesalahan dalam Bahasa Indonesia
     */
    public function messages(): array
    {
        return [
            'sender_name.required'  => 'Nama lengkap Anda wajib diisi.',
            'sender_name.min'       => 'Nama lengkap minimal terdiri dari 3 karakter.',
            'sender_email.required' => 'Alamat email resmi wajib diisi agar tim kami dapat membalas.',
            'sender_email.email'    => 'Format alamat email tidak valid atau domain tidak ditemukan.',
            'phone_number.regex'    => 'Nomor telepon hanya boleh berisi angka, spasi, tanda (+), atau (-).',
            'subject.required'      => 'Subjek kebutuhan proyek wajib diisi.',
            'subject.min'           => 'Subjek terlalu singkat, minimal 5 karakter.',
            'message.required'      => 'Rincian pesan kebutuhan proyek tidak boleh kosong.',
            'message.min'           => 'Mohon jelaskan kebutuhan proyek Anda minimal 15 karakter.',
        ];
    }
}