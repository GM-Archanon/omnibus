import { ContactHero } from "@/components/contact-hero"
import { ContactSection } from "@/components/contact-section"
import { OfficeLocations } from "@/components/office-locations"

export default function ContactPage() {
  return (
    <main className="min-h-screen">
      <ContactHero />
      <ContactSection />
      <OfficeLocations />
    </main>
  )
}
