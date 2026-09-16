module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  safelist: [
    'text-[2.75rem]',
    'text-[2.25rem]',
    'text-[2rem]',
    'text-[1.875rem]',
    'text-[1.625rem]',
    'text-[1.5rem]',
    'text-[1.375rem]',
    'text-[1.25rem]',
  ],

  theme: {
    extend: {
      colors: {
        paper: '#E6E4DC',
        well: '#DAD7CD',
        plate: '#F4F2EC',
        ink: '#191C18',
        graphite: '#6C7068',
        ultra: '#2438C8',
        periwinkle: '#97A4FF',
        rule: 'rgba(25,28,24,0.16)',
        hair: 'rgba(25,28,24,0.09)',
      },

      fontFamily: {
        display: [
          ['Fraunces', 'Georgia', 'serif'],
          { fontVariationSettings: "'opsz' 96, 'SOFT' 20, 'WONK' 1" },
        ],
        sans: [
          ['Archivo', 'system-ui', 'sans-serif'],
          { fontVariationSettings: "'wdth' 100" },
        ],
        mono: [
          ['"Martian Mono"', 'ui-monospace', 'monospace'],
          { fontVariationSettings: "'wdth' 87.5" },
        ],
      },

      fontSize: {
        'display-xl': ['clamp(3.25rem,10.5vw,8.75rem)', { lineHeight: '0.82', letterSpacing: '-0.035em' }],
        'display-l': ['clamp(2.25rem,5.4vw,4rem)', { lineHeight: '0.88', letterSpacing: '-0.025em' }],
        'display-m': ['clamp(1.75rem,3.2vw,2.5rem)', { lineHeight: '0.95', letterSpacing: '-0.025em' }],
        'display-s': ['1.25rem', { lineHeight: '1.15', letterSpacing: '-0.02em' }],
        figure: ['1.75rem', { lineHeight: '1', letterSpacing: '-0.02em' }],
        label: ['0.625rem', { lineHeight: '1.4', letterSpacing: '0.14em' }],
        meta: ['0.6875rem', { lineHeight: '1.4', letterSpacing: '0.06em' }],
        spec: ['0.5625rem', { lineHeight: '1.4', letterSpacing: '0.1em' }],
        lede: ['1.0625rem', { lineHeight: '1.6' }],
      },

      boxShadow: {
        sheet: '5px 5px 0 #DAD7CD',
        'sheet-slip': '7px 7px 0 #2438C8',
        key: '3px 3px 0 #DAD7CD',
        'key-slip': '4px 4px 0 #2438C8',
        'key-press': '1px 1px 0 #2438C8',
        'dark-slip': '5px 5px 0 #2438C8',
      },

      maxWidth: { shell: '1440px' },

      keyframes: {
        'set-in': {
          '0%': {
            opacity: '0',
            fontVariationSettings: "'opsz' 144, 'SOFT' 100, 'WONK' 1, 'wght' 100",
            transform: 'translateY(0.14em)',
          },
          '100%': {
            opacity: '1',
            fontVariationSettings: "'opsz' 144, 'SOFT' 30, 'WONK' 1, 'wght' 400",
            transform: 'none',
          },
        },
        'fade-up': {
          '0%': { opacity: '0', transform: 'translateY(10px)' },
          '100%': { opacity: '1', transform: 'none' },
        },
      },

      animation: {
        'set-in': 'set-in 900ms cubic-bezier(0.2,0.7,0.2,1) both',
        'fade-up': 'fade-up 700ms cubic-bezier(0.2,0.7,0.2,1) both',
      },
    },
  },

  plugins: [],
};
