<style>
    @media print {
        @page { size: A4; margin: 8mm; }
        body :not(:has(#result)):not(#result):not(#result *), #result .no-print { display: none !important; }
        body, main, main > div { margin: 0 !important; padding: 0 !important; min-height: 0 !important; background: #fff !important; }
        #result { margin: 0 !important; padding: 0 !important; box-shadow: none; zoom: 0.8; }
        #result > * + * { margin-top: 10px !important; }
        #result th, #result td { padding-top: 3px; padding-bottom: 3px; }
    }
</style>
