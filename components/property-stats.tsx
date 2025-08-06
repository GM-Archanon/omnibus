import { Card, CardContent } from "@/components/ui/card"
import { Home, MapPin, Building2, TrendingUp, DollarSign, Map } from "lucide-react"

export function PropertyStats() {
  const stats = [
    {
      number: "500,000+",
      label: "Homes delivered nationwide",
      icon: Home,
      color: "text-blue-600",
    },
    {
      number: "49",
      label: "Provinces with active developments",
      icon: MapPin,
      color: "text-green-600",
    },
    {
      number: "147",
      label: "Cities and municipalities reached",
      icon: Building2,
      color: "text-purple-600",
    },
    {
      number: "60+",
      label: "Vista Estates in development pipeline",
      icon: TrendingUp,
      color: "text-orange-600",
    },
    {
      number: "1,600,000+ sqm",
      label: "Commercial gross floor area under management",
      icon: Building2,
      color: "text-indigo-600",
    },
    {
      number: "3,000 hectares",
      label: "Landbank secured for long-term growth",
      icon: Map,
      color: "text-red-600",
    },
    {
      number: "₱10.3 billion",
      label: "Net income recorded in 2023",
      icon: DollarSign,
      color: "text-yellow-600",
    },
  ]

  return (
    <section className="py-16 bg-white">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Track Record</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Numbers that speak to our scale, growth, and commitment to Filipino communities
          </p>
        </div>

        <div className="flex justify-center">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 max-w-6xl">
            {stats.map((stat, index) => (
              <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-all duration-300 group">
                <CardContent className="p-6 text-center">
                  <div className="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                    <stat.icon className={`w-8 h-8 ${stat.color}`} />
                  </div>
                  <div className="text-2xl md:text-3xl font-bold text-gray-900 mb-2">{stat.number}</div>
                  <div className="text-gray-600 text-sm">{stat.label}</div>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
