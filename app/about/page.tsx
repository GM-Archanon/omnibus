import { AboutHero } from "@/components/about-hero"
import { CompanyHistory } from "@/components/company-history"
// import { Leadership } from "@/components/leadership"
import { Awards } from "@/components/awards"
import { PropertyStats } from "@/components/property-stats"

export default function AboutPage() {
  return (
    <main className="min-h-screen">
      <AboutHero />
      <CompanyHistory />
      <PropertyStats />
      {/* <Leadership /> */}
      <Awards />
    </main>
  )
}
