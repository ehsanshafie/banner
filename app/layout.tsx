import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "نوار پیشنهاد سه‌بعدی",
  description: "دموی بنر تبلیغاتی سه‌بعدی و ریسپانسیو برای فروشگاه آنلاین",
};

export default function RootLayout({
  children,
}: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="fa" dir="rtl">
      <body>{children}</body>
    </html>
  );
}
