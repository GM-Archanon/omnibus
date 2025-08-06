// app/properties/page.tsx
export const dynamic = "force-dynamic" // ✅ Add this

import { PropertyListing } from "@/components/property-listing"
import { PropertyFilters } from "@/components/property-filters"

interface Property {
  id: number
  name: string
  location: string
  price: string
  monthlyPayment: string
  image: string
  beds: number
  baths: number
  area: string
  lotArea: string | null
  type: string
  featured: boolean
  rating: number
  amenities: string[]
  developer: string
  turnover: string
}

async function fetchProperties(filters: Record<string, string | number> = {}): Promise<Property[]> {
  try {
    const queryParams = new URLSearchParams(filters as Record<string, string>).toString()
    const response = await fetch(`${process.env.API_BASE_URL}/api/properties.php?${queryParams}`, {
      cache: "no-store",
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`)
    }

    const json = await response.json()
return json.data // 👈 this ensures you return only the array

  } catch (error) {
    console.error("Failed to fetch properties:", error)
    return []
  }
}

export default async function PropertiesPage() {
  const properties = await fetchProperties()

  return (
    <div className="container mx-auto px-4 py-8">
      <h1 className="text-4xl font-bold text-center mb-8">Our Properties</h1>
      <div className="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-8">
        <aside>
          <PropertyFilters />
        </aside>
        <main>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {properties.map((property) => (
              <PropertyListing key={property.id} property={property} />
            ))}
          </div>
        </main>
      </div>
    </div>
  )
}
