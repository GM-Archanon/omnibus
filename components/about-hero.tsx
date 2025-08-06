export function AboutHero() {
  return (
    <section className="relative py-24 bg-gradient-to-r from-blue-600 to-green-600 text-white overflow-hidden">
      <div className="absolute inset-0">
        <img
          src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&h=800"
          alt="Modern buildings"
          className="w-full h-full object-cover opacity-20"
        />
      </div>

      <div className="relative container mx-auto px-4 text-center">
        <h1 className="text-4xl md:text-6xl font-bold mb-6">About Omnibus</h1>
        <p className="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
          Building dreams, creating communities, and shaping the future of Philippine real estate for over 25 years.
        </p>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-2xl mx-auto">
          <div>
            <div className="text-3xl font-bold mb-2">25+</div>
            <div className="text-sm opacity-90">Years of Excellence</div>
          </div>
          <div>
            <div className="text-3xl font-bold mb-2">50K+</div>
            <div className="text-sm opacity-90">Happy Families</div>
          </div>
          <div>
            <div className="text-3xl font-bold mb-2">45+</div>
            <div className="text-sm opacity-90">Developments</div>
          </div>
          <div>
            <div className="text-3xl font-bold mb-2">25+</div>
            <div className="text-sm opacity-90">Awards Won</div>
          </div>
        </div>
      </div>
    </section>
  )
}
