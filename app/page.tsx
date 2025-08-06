import { Hero } from "@/components/hero"
import { FeaturedProperties } from "@/components/featured-properties"
import { PropertyStats } from "@/components/property-stats"
import { Testimonials } from "@/components/testimonials"

export default function HomePage() {
  return (
    <div className="min-h-screen">
      <Hero />
      <FeaturedProperties />
      <PropertyStats />
      <Testimonials />
    </div>
  )
}
