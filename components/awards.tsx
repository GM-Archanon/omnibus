import { Card, CardContent } from "@/components/ui/card"
import { Award, Trophy, Star, Medal, MapPin } from "lucide-react"

export function Awards() {
  const awards = [
    {
      year: "2023",
      title: "Best Mixed‑Use Development in Visayas & Mindanao",
      organization: "Lamudi The Outlook Awards",
      icon: Star,
      color: "text-blue-600",
    },
    {
      year: "2023",
      title: "Best Township Development in Luzon",
      organization: "DOT Property Awards",
      icon: Medal,
      color: "text-purple-600",
    },
    {
      year: "2023",
      title: "Exemplary Developer of National Significance",
      organization: "CREBA Pillar Awards",
      icon: Award,
      color: "text-orange-600",
    },
    {
      year: "2024",
      title: "Best Mixed‑Use Development in Luzon",
      organization: "Lamudi The Outlook Awards",
      icon: Trophy,
      color: "text-yellow-600",
    },
    {
      year: "2024",
      title: "Best Mixed‑Use Development in Visayas & Mindanao",
      organization: "Lamudi The Outlook Awards",
      icon: Award,
      color: "text-green-600",
    },
    {
      year: "2025",
      title: "Best Real Estate CEO & CFO",
      organization: "International Finance Business Awards",
      icon: Trophy,
      color: "text-red-600",
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Awards & Recognition</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Honoring our commitment to design excellence, innovation, and community impact
          </p>
        </div>

        <div className="flex justify-center">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl">
            {awards.map((award, index) => (
              <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-all duration-300 group">
                <CardContent className="p-6 text-center">
                  <div
                    className={`w-16 h-16 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center group-hover:scale-110 transition-transform`}
                  >
                    <award.icon className={`w-8 h-8 ${award.color}`} />
                  </div>
                  <div className="text-sm font-medium text-gray-500 mb-2">{award.year}</div>
                  <h3 className="text-lg font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
                    {award.title}
                  </h3>
                  <div className="text-sm font-medium text-blue-600">{award.organization}</div>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>

        {/* Industry Recognition Stats */}
        <div className="mt-16 bg-gradient-to-r from-blue-600 to-green-600 rounded-2xl p-8 text-white">
          <div className="text-center mb-8">
            <h3 className="text-2xl md:text-3xl font-bold mb-4">Industry Recognition</h3>
            <p className="text-lg opacity-90">
              Metrics that underscore Vista Land's leadership in Philippine real estate
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div className="text-center">
              <div className="flex items-center justify-center mb-3">
                <Trophy className="w-8 h-8 mr-2" />
                <div className="text-2xl md:text-3xl font-bold">Multiple</div>
              </div>
              <div className="text-sm opacity-90">
                Industry awards, including regional and national honors in design, sustainability, and township
                development
              </div>
            </div>
            <div className="text-center">
              <div className="flex items-center justify-center mb-3">
                <Award className="w-8 h-8 mr-2" />
                <div className="text-2xl md:text-3xl font-bold">4+</div>
              </div>
              <div className="text-sm opacity-90">
                Major categories: mixed-use, township, premium housing, and vertical residences
              </div>
            </div>
            <div className="text-center">
              <div className="flex items-center justify-center mb-3">
                <MapPin className="w-8 h-8 mr-2" />
                <div className="text-2xl md:text-3xl font-bold">3</div>
              </div>
              <div className="text-sm opacity-90">Geographic impact spanning Luzon, Visayas, and Mindanao</div>
            </div>
            <div className="text-center">
              <div className="flex items-center justify-center mb-3">
                <Medal className="w-8 h-8 mr-2" />
                <div className="text-2xl md:text-3xl font-bold">Integrated</div>
              </div>
              <div className="text-sm opacity-90">
                Developments that blend residential, commercial, and lifestyle elements into self‑sustaining communities
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
