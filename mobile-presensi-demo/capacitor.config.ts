import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'com.mahasiswa.presensi',
  appName: 'FacePresence',
  webDir: 'dist'
  server: {
    androidScheme: 'http' 
  }
};

export default config;
