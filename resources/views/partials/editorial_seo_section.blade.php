    <!-- ======================================================== -->
    <!-- GLOBAL REUSABLE SECTION: EDITORIAL SEO CONTENT           -->
    <!-- Home page: content comes from CMS (Pages > Home >        -->
    <!-- Long Content). Other pages / no record: exact default    -->
    <!-- texts from LongContentSection::defaultBlocks().          -->
    <!-- ======================================================== -->
    @php
        $longContentSection = $longContentSection ?? null;
        $longContentVisible = !isset($longContentSection) || $longContentSection === null || $longContentSection->is_active !== false;
    @endphp
    @if($longContentVisible)
    @once
    <style>
        .long-content {
            max-width: 100%;
            overflow-x: clip;
            overflow-y: visible;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 400 !important;
            font-size: 14px !important;
            line-height: 1.65 !important;
            color: #374151 !important;
            white-space: normal !important;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .long-content * {
            max-width: 100%;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif !important;
            white-space: normal !important;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .long-content h1, .long-content h2, .long-content h3,
        .long-content h4, .long-content h5, .long-content h6 {
            font-weight: 700 !important;
            color: #111827 !important;
            letter-spacing: -0.015em !important;
            line-height: 1.3 !important;
            display: block !important;
        }
        .long-content h1 { font-size: 24px !important; margin: 0 0 12px !important; }
        .long-content h2 { font-size: 20px !important; margin: 28px 0 10px !important; }
        .long-content h3 { font-size: 18px !important; margin: 24px 0 8px !important; }
        .long-content h4 { font-size: 16px !important; margin: 20px 0 8px !important; }
        .long-content h5 { font-size: 15px !important; margin: 16px 0 6px !important; }
        .long-content h6 { font-size: 14px !important; margin: 14px 0 6px !important; text-transform: uppercase; letter-spacing: 0.04em; }
        .long-content h1:first-child, .long-content h2:first-child, .long-content h3:first-child { margin-top: 0 !important; }
        .long-content p, .long-content ul, .long-content ol, .long-content li {
            font-size: 14px !important;
            font-weight: 400 !important;
            color: #374151 !important;
            line-height: 1.65 !important;
        }
        .long-content p { margin: 0 0 10px !important; }
        .long-content ul { list-style-type: disc !important; margin: 0 0 12px !important; padding-left: 22px !important; }
        .long-content ol { list-style-type: decimal !important; margin: 0 0 12px !important; padding-left: 22px !important; }
        .long-content li { display: list-item !important; margin-bottom: 4px !important; }
        .long-content strong, .long-content b {
            font-weight: 600 !important;
            color: #111827 !important;
        }
        .long-content a { color: #BE1C2A !important; text-decoration: underline !important; }
        .long-content blockquote { border-left: 4px solid #BE1C2A !important; padding: 4px 0 4px 18px !important; margin: 18px 0 !important; color: #4b5563 !important; font-style: italic; }
        .long-content pre { background: #111827 !important; color: #f9fafb !important; padding: 16px !important; border-radius: 10px !important; overflow-x: auto !important; margin: 18px 0 !important; font-size: 13px !important; line-height: 1.6 !important; white-space: pre !important; }
        .long-content table { border-collapse: collapse !important; width: 100% !important; table-layout: auto !important; margin: 18px 0 !important; font-size: 14px !important; }
        .long-content th, .long-content td { border: 1px solid #d1d5db !important; padding: 8px 12px !important; text-align: left !important; font-weight: 400 !important; word-break: normal !important; overflow-wrap: normal !important; }
        .long-content th { background: #f9fafb !important; font-weight: 600 !important; color: #111827 !important; }
        .long-content hr { border: 0; border-top: 1px solid #e5e7eb !important; margin: 24px 0 !important; }
        .long-content img { width: 100% !important; max-width: 100% !important; height: 420px !important; object-fit: cover !important; border-radius: 12px !important; margin: 14px 0 !important; display: block !important; }
        .long-content p:empty::before { content: "\00a0"; }
        @media (max-width: 640px) {
            .long-content h1 { font-size: 21px !important; margin: 0 0 10px !important; }
            .long-content h2 { font-size: 18px !important; margin: 22px 0 8px !important; }
            .long-content h3 { font-size: 16px !important; margin: 18px 0 8px !important; }
            .long-content h4 { font-size: 15px !important; margin: 14px 0 6px !important; }
            .long-content h5, .long-content h6 { font-size: 14px !important; margin: 12px 0 6px !important; }
            .long-content p, .long-content ul, .long-content ol, .long-content li { font-size: 13.5px !important; line-height: 1.6 !important; }
            .long-content p, .long-content ul, .long-content ol { margin: 0 0 10px !important; }
            .long-content img { height: 240px !important; }
            .long-content table { display: block !important; width: 100% !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; font-size: 12.5px !important; }
            .long-content th, .long-content td { padding: 8px 10px !important; min-width: 110px !important; white-space: normal !important; word-break: normal !important; overflow-wrap: normal !important; }
        }
    </style>
    @endonce
    <section class="w-full bg-white text-gray-900 py-12 sm:py-16 md:py-20 px-4 sm:px-6 md:px-12 font-sans border-t border-gray-100 relative z-10">
        <div class="max-w-[1300px] mx-auto text-left">
            <div class="max-w-[920px] long-content">
                {!! $longContentSection?->content_html ?? \App\Models\LongContentSection::defaultContentHtml() !!}
            </div>
        </div>
    </section>
    @endif
