export function CompanyHistory() {
  const milestones = [
    {
      year: "2007",
      title: "Company Founded",
      description:
        "Vista Land was established to meet the growing demand for quality homes across the country, serving Filipino families through strategic and sustainable developments.",
      image: "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=600&h=400",
    },
    {
      year: "2007–2010",
      title: "First Major Development",
      description:
        "Rolled out flagship residential brands, setting the standard in community living with thoughtfully designed homes in well-planned environments.",
      image: "https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=600&h=400",
    },
    {
      year: "2011–2015",
      title: "Expansion Nationwide",
      description:
        "Rapidly expanded to cover major cities and municipalities across Luzon, Visayas, and Mindanao—bringing its vision of integrated living to more Filipinos.",
      image: "https://images.unsplash.com/photo-1545324418-cc1a3fa10b02?auto=format&fit=crop&w=600&h=400",
    },
    {
      year: "2016–2019",
      title: "Innovation in Design",
      description:
        "Launched mixed-use, master-planned communities under the Vista Estates brand—seamlessly blending residential, commercial, and lifestyle zones.",
      image: "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&h=400",
    },
    {
      year: "2020–2023",
      title: "Digital Transformation",
      description:
        "Adopted end-to-end digital platforms for sales, property viewing, and customer engagement, making the homeownership experience more accessible and modern.",
      image: "https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=600&h=400",
    },
    {
      year: "2024 and Beyond",
      title: "Future Forward",
      description:
        "Driving innovation in sustainable development, smart home integration, and the continued rollout of landmark Vista Estates across the country.",
      image: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=600&h=400",
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Journey</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            From a single vision to becoming one of the Philippines' most trusted real estate developers
          </p>
        </div>

        <div className="max-w-4xl mx-auto">
          {milestones.map((milestone, index) => (
            <div
              key={index}
              className={`flex flex-col md:flex-row items-center mb-12 ${index % 2 === 1 ? "md:flex-row-reverse" : ""}`}
            >
              <div className="md:w-1/2 mb-6 md:mb-0">
                <img
                  src={milestone.image || "/placeholder.svg"}
                  alt={milestone.title}
                  className="w-full h-64 object-cover rounded-2xl shadow-lg"
                />
              </div>
              <div className={`md:w-1/2 ${index % 2 === 1 ? "md:pr-8" : "md:pl-8"}`}>
                <div className="text-4xl font-bold text-blue-600 mb-2">{milestone.year}</div>
                <h3 className="text-2xl font-bold text-gray-900 mb-4">{milestone.title}</h3>
                <p className="text-gray-700 leading-relaxed">{milestone.description}</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
