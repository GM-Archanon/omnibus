"use client"

import { useState } from "react"
import { useRouter, useSearchParams } from "next/navigation"
import { Button } from "@/components/ui/button"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Search } from "lucide-react"

export function PropertyFilters() {
  const router = useRouter()
  const searchParams = useSearchParams()

  const [location, setLocation] = useState(searchParams.get("location") || "all-locations")
  const [propertyType, setPropertyType] = useState(searchParams.get("propertyType") || "all-types")
  const [priceRange, setPriceRange] = useState(searchParams.get("priceRange") || "all-prices")

  const locations = [
    { value: "all-locations", label: "All Locations" },
    { value: "metro-manila", label: "Metro Manila" },
    { value: "cavite", label: "Cavite" },
    { value: "laguna", label: "Laguna" },
    { value: "bulacan", label: "Bulacan" },
    { value: "rizal", label: "Rizal" },
    { value: "pampanga", label: "Pampanga" },
    { value: "batangas", label: "Batangas" },
    { value: "cebu", label: "Cebu" },
    { value: "davao", label: "Davao" },
  ]

  const propertyTypes = [
    { value: "all-types", label: "All Types" },
    { value: "house-and-lot", label: "House and Lot" },
    { value: "condominium", label: "Condominium" },
    { value: "townhouse", label: "Townhouse" },
    { value: "lot-only", label: "Lot Only" },
  ]

  const priceRanges = [
    { value: "all-prices", label: "All Prices" },
    { value: "0-2000000", label: "₱0 - ₱2M" },
    { value: "2000000-5000000", label: "₱2M - ₱5M" },
    { value: "5000000-10000000", label: "₱5M - ₱10M" },
    { value: "10000000-20000000", label: "₱10M - ₱20M" },
    { value: "20000000-50000000", label: "₱20M - ₱50M" },
    { value: "50000000+", label: "₱50M+" },
  ]

  const handleSearch = () => {
    const params = new URLSearchParams()

    if (location !== "all-locations") params.set("location", location)
    if (propertyType !== "all-types") params.set("propertyType", propertyType)
    if (priceRange !== "all-prices") params.set("priceRange", priceRange)

    const queryString = params.toString()
    router.push(`/properties${queryString ? `?${queryString}` : ""}`)
  }

  const handleClearFilters = () => {
    setLocation("all-locations")
    setPropertyType("all-types")
    setPriceRange("all-prices")
    router.push("/properties")
  }

  return (
    <div className="bg-white p-6 rounded-lg shadow-lg mb-8">
      <h2 className="text-2xl font-bold text-gray-900 mb-6">Search Properties</h2>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Location</label>
          <Select value={location} onValueChange={setLocation}>
            <SelectTrigger>
              <SelectValue placeholder="Select location" />
            </SelectTrigger>
            <SelectContent>
              {locations.map((loc) => (
                <SelectItem key={loc.value} value={loc.value}>
                  {loc.label}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>

        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
          <Select value={propertyType} onValueChange={setPropertyType}>
            <SelectTrigger>
              <SelectValue placeholder="Select type" />
            </SelectTrigger>
            <SelectContent>
              {propertyTypes.map((type) => (
                <SelectItem key={type.value} value={type.value}>
                  {type.label}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>

        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
          <Select value={priceRange} onValueChange={setPriceRange}>
            <SelectTrigger>
              <SelectValue placeholder="Select price range" />
            </SelectTrigger>
            <SelectContent>
              {priceRanges.map((range) => (
                <SelectItem key={range.value} value={range.value}>
                  {range.label}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>
      </div>

      <div className="flex flex-col sm:flex-row gap-4">
        <Button onClick={handleSearch} className="flex-1 bg-blue-600 hover:bg-blue-700">
          <Search className="w-4 h-4 mr-2" />
          Search Properties
        </Button>
        <Button onClick={handleClearFilters} variant="outline" className="flex-1 bg-transparent">
          Clear Filters
        </Button>
      </div>
    </div>
  )
}
