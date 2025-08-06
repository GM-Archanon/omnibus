// IMPLEMENTATION NOTE: Complete property database with all developments
// This extends the existing properties.ts with the full list of developments

export interface PropertyDevelopment {
  id: number
  name: string
  type: "Township" | "Condominium" | "Subdivision"
  developer: string
  locations: Array<{
    region: string
    province: string
    municipality: string
    projectCode: string
  }>
  description: string
  category: string
  featured: boolean
}

// COMPLETE DEVELOPMENT LIST - REPLACE MOCK DATA ON IMPLEMENTATION
export const allDevelopments: PropertyDevelopment[] = [
  // TOWNSHIPS & MIXED-USE DEVELOPMENTS
  {
    id: 1,
    name: "Villar City",
    type: "Township",
    developer: "Vista Land",
    locations: [
      { region: "Metro Manila", province: "Metro Manila", municipality: "Las Piñas", projectCode: "VC-LP" },
      { region: "Cavite", province: "Cavite", municipality: "Bacoor", projectCode: "VC-BC" },
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "VC-DS" },
      { region: "Metro Manila", province: "Metro Manila", municipality: "Muntinlupa", projectCode: "VC-MN" },
    ],
    description: "Integrated township development with residential, commercial, and recreational facilities",
    category: "Mixed-Use Township",
    featured: true,
  },
  {
    id: 2,
    name: "Milano",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "Bacoor", projectCode: "ML-BC" }],
    description: "Italian-inspired township with luxury residential and commercial components",
    category: "Luxury Township",
    featured: true,
  },
  {
    id: 3,
    name: "Praverde",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "PV-DS" }],
    description: "Sustainable township development with green building practices",
    category: "Eco Township",
    featured: true,
  },
  {
    id: 4,
    name: "Allegria",
    type: "Township",
    developer: "Crown Asia",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "General Trias", projectCode: "AL-GT" }],
    description: "Premium golf and country club community with luxury amenities",
    category: "Golf Township",
    featured: true,
  },
  {
    id: 5,
    name: "Stanza",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "Tanza", projectCode: "ST-TZ" }],
    description: "Modern township with integrated lifestyle and commercial facilities",
    category: "Lifestyle Township",
    featured: false,
  },
  {
    id: 6,
    name: "Zentria",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "Silang-Tagaytay", projectCode: "ZT-ST" }],
    description: "Mountain township with cool climate and scenic views",
    category: "Mountain Township",
    featured: true,
  },
  {
    id: 7,
    name: "Aspen",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Bulacan", province: "Bulacan", municipality: "San Jose del Monte", projectCode: "AS-SJ" }],
    description: "Northern Metro Manila township with modern urban planning",
    category: "Urban Township",
    featured: true,
  },
  {
    id: 8,
    name: "North Commons",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Metro Manila", province: "Metro Manila", municipality: "Caloocan", projectCode: "NC-CL" }],
    description: "Transit-oriented development with mixed-use facilities",
    category: "TOD Township",
    featured: false,
  },
  {
    id: 9,
    name: "Vidarte",
    type: "Township",
    developer: "Crown Asia",
    locations: [{ region: "Rizal", province: "Rizal", municipality: "Antipolo", projectCode: "VD-AP" }],
    description: "Art-inspired community with creative spaces and cultural amenities",
    category: "Arts Township",
    featured: false,
  },
  {
    id: 10,
    name: "Querencia",
    type: "Township",
    developer: "Crown Asia",
    locations: [{ region: "Ilocos Sur", province: "Ilocos Sur", municipality: "Vigan", projectCode: "QR-VG" }],
    description: "Heritage-inspired development preserving local culture and architecture",
    category: "Heritage Township",
    featured: true,
  },
  {
    id: 11,
    name: "Ylana",
    type: "Township",
    developer: "Vista Land",
    locations: [{ region: "Pangasinan", province: "Pangasinan", municipality: "Alaminos", projectCode: "YL-AL" }],
    description: "Coastal township near Hundred Islands with beach access",
    category: "Coastal Township",
    featured: true,
  },
  {
    id: 12,
    name: "Montessa",
    type: "Township",
    developer: "Crown Asia",
    locations: [{ region: "Zambales", province: "Zambales", municipality: "Subic", projectCode: "MT-SB" }],
    description: "Beachfront luxury development with marina and resort facilities",
    category: "Beach Resort Township",
    featured: true,
  },
  {
    id: 13,
    name: "Bramasole",
    type: "Township",
    developer: "Crown Asia",
    locations: [{ region: "Ilocos Norte", province: "Ilocos Norte", municipality: "Laoag", projectCode: "BR-LG" }],
    description: "Mediterranean-inspired community in Northern Luzon",
    category: "Mediterranean Township",
    featured: false,
  },

  // VERTICAL/CONDOMINIUM PROJECTS
  {
    id: 14,
    name: "Cercana Manila",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Metro Manila", province: "Metro Manila", municipality: "Manila", projectCode: "CM-MN" }],
    description: "Urban condominium in the heart of Manila with modern amenities",
    category: "Urban Condominium",
    featured: true,
  },
  {
    id: 15,
    name: "Kizuna Heights",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Metro Manila", province: "Metro Manila", municipality: "Manila", projectCode: "KH-MN" }],
    description: "Japanese-inspired condominium with zen design and amenities",
    category: "Themed Condominium",
    featured: false,
  },
  {
    id: 16,
    name: "Crosswalk Tower",
    type: "Condominium",
    developer: "Vista Land",
    locations: [
      { region: "Metro Manila", province: "Metro Manila", municipality: "Mandaluyong", projectCode: "CW-MD" },
    ],
    description: "High-rise condominium with direct mall access and urban connectivity",
    category: "Mall-Connected Condominium",
    featured: true,
  },
  {
    id: 17,
    name: "Madrid Towers at Hermosa",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Cavite", province: "Cavite", municipality: "Bacoor", projectCode: "MT-BC" }],
    description: "Twin towers with Spanish-inspired architecture and premium amenities",
    category: "Themed Condominium",
    featured: true,
  },
  {
    id: 18,
    name: "Silaya Residences",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Bulacan", province: "Bulacan", municipality: "Bulacan Province", projectCode: "SR-BL" }],
    description: "Mid-rise condominium with family-friendly amenities in Bulacan",
    category: "Family Condominium",
    featured: false,
  },
  {
    id: 19,
    name: "The Upstate",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Laguna", province: "Laguna", municipality: "Laguna Province", projectCode: "UP-LG" }],
    description: "Modern condominium with Laguna de Bay views and resort amenities",
    category: "Lakeside Condominium",
    featured: true,
  },
  {
    id: 20,
    name: "Augusta Residences",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Iloilo", province: "Iloilo", municipality: "Iloilo City", projectCode: "AR-IL" }],
    description: "Premium condominium in Iloilo's central business district",
    category: "CBD Condominium",
    featured: true,
  },
  {
    id: 21,
    name: "Frontera",
    type: "Condominium",
    developer: "Vista Land",
    locations: [{ region: "Davao", province: "Davao del Sur", municipality: "Davao City", projectCode: "FR-DV" }],
    description: "High-rise living in Davao with mountain and city views",
    category: "Urban Condominium",
    featured: true,
  },
  {
    id: 22,
    name: "Soleia",
    type: "Condominium",
    developer: "Vista Land",
    locations: [
      { region: "Caraga", province: "Surigao del Norte", municipality: "Caraga Region", projectCode: "SL-CG" },
    ],
    description: "Beachfront condominium with tropical resort-style amenities",
    category: "Beach Condominium",
    featured: true,
  },

  // HORIZONTAL/SUBDIVISION PROJECTS
  {
    id: 23,
    name: "Camella Communities Nationwide",
    type: "Subdivision",
    developer: "Camella",
    locations: [
      // Metro Manila
      { region: "Metro Manila", province: "Metro Manila", municipality: "Quezon City", projectCode: "CM-QC" },
      { region: "Metro Manila", province: "Metro Manila", municipality: "Las Piñas", projectCode: "CM-LP" },
      { region: "Metro Manila", province: "Metro Manila", municipality: "Muntinlupa", projectCode: "CM-MN" },
      { region: "Metro Manila", province: "Metro Manila", municipality: "Caloocan", projectCode: "CM-CL" },
      // Cavite
      { region: "Cavite", province: "Cavite", municipality: "Bacoor", projectCode: "CM-BC" },
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "CM-DS" },
      { region: "Cavite", province: "Cavite", municipality: "General Trias", projectCode: "CM-GT" },
      { region: "Cavite", province: "Cavite", municipality: "Imus", projectCode: "CM-IM" },
      { region: "Cavite", province: "Cavite", municipality: "Silang", projectCode: "CM-SL" },
      // Laguna
      { region: "Laguna", province: "Laguna", municipality: "Sta. Rosa", projectCode: "CM-SR" },
      { region: "Laguna", province: "Laguna", municipality: "Calamba", projectCode: "CM-CB" },
      { region: "Laguna", province: "Laguna", municipality: "Biñan", projectCode: "CM-BN" },
      // Rizal
      { region: "Rizal", province: "Rizal", municipality: "Antipolo", projectCode: "CM-AP" },
      { region: "Rizal", province: "Rizal", municipality: "Rodriguez", projectCode: "CM-RD" },
      // Bulacan
      { region: "Bulacan", province: "Bulacan", municipality: "Malolos", projectCode: "CM-ML" },
      { region: "Bulacan", province: "Bulacan", municipality: "San Jose del Monte", projectCode: "CM-SJ" },
      { region: "Bulacan", province: "Bulacan", municipality: "Marilao", projectCode: "CM-MR" },
      // Pampanga
      { region: "Pampanga", province: "Pampanga", municipality: "Angeles", projectCode: "CM-AN" },
      { region: "Pampanga", province: "Pampanga", municipality: "San Fernando", projectCode: "CM-SF" },
      // Batangas
      { region: "Batangas", province: "Batangas", municipality: "Lipa", projectCode: "CM-LI" },
      { region: "Batangas", province: "Batangas", municipality: "Batangas City", projectCode: "CM-BT" },
      // Nueva Ecija
      { region: "Nueva Ecija", province: "Nueva Ecija", municipality: "Santa Rosa", projectCode: "CM-NE" },
      // Visayas
      { region: "Cebu", province: "Cebu", municipality: "Cebu City", projectCode: "CM-CE" },
      { region: "Cebu", province: "Cebu", municipality: "Lapu-Lapu", projectCode: "CM-LL" },
      { region: "Iloilo", province: "Iloilo", municipality: "Iloilo City", projectCode: "CM-IL" },
      { region: "Bacolod", province: "Negros Occidental", municipality: "Bacolod", projectCode: "CM-BC" },
      // Mindanao
      { region: "Davao", province: "Davao del Sur", municipality: "Davao City", projectCode: "CM-DV" },
      { region: "Cagayan de Oro", province: "Misamis Oriental", municipality: "Cagayan de Oro", projectCode: "CM-CO" },
      // Others
      { region: "Baguio", province: "Benguet", municipality: "Baguio", projectCode: "CM-BG" },
      { region: "Palawan", province: "Palawan", municipality: "Puerto Princesa", projectCode: "CM-PW" },
    ],
    description: "Nationwide affordable housing communities with complete amenities",
    category: "Affordable Housing",
    featured: true,
  },
  {
    id: 24,
    name: "Crown Asia Subdivisions",
    type: "Subdivision",
    developer: "Crown Asia",
    locations: [
      // Metro Manila
      { region: "Metro Manila", province: "Metro Manila", municipality: "Quezon City", projectCode: "CA-QC" },
      { region: "Metro Manila", province: "Metro Manila", municipality: "Parañaque", projectCode: "CA-PR" },
      // Cavite - Premium Projects
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "CA-VL" }, // Valenza
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "CA-PT" }, // Ponticelli
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "CA-CI" }, // Citta Italia
      { region: "Cavite", province: "Cavite", municipality: "Dasmariñas", projectCode: "CA-PS" }, // Portofino South
      { region: "Cavite", province: "Cavite", municipality: "General Trias", projectCode: "CA-AG" }, // Augusta
      { region: "Cavite", province: "Cavite", municipality: "General Trias", projectCode: "CA-PM" }, // Palmera
      { region: "Cavite", province: "Cavite", municipality: "Silang", projectCode: "CA-CW" }, // Crosswinds
      { region: "Cavite", province: "Cavite", municipality: "Silang", projectCode: "CA-TL" }, // Twin Lakes
      { region: "Cavite", province: "Cavite", municipality: "Imus", projectCode: "CA-CS" }, // Castellana
      { region: "Cavite", province: "Cavite", municipality: "Imus", projectCode: "CA-ST" }, // Santorini
      // Laguna
      { region: "Laguna", province: "Laguna", municipality: "Sta. Rosa", projectCode: "CA-GF" }, // Greenfield City
      { region: "Laguna", province: "Laguna", municipality: "Sta. Rosa", projectCode: "CA-NV" }, // Nuvali Residences
      { region: "Laguna", province: "Laguna", municipality: "Calamba", projectCode: "CA-MH" }, // Makiling Heights
      // Rizal
      { region: "Rizal", province: "Rizal", municipality: "Antipolo", projectCode: "CA-PS" }, // Pine Suites
      { region: "Rizal", province: "Rizal", municipality: "Antipolo", projectCode: "CA-VV" }, // Vista Verde
      // Batangas
      { region: "Batangas", province: "Batangas", municipality: "Lipa", projectCode: "CA-LI" },
      // Cebu
      { region: "Cebu", province: "Cebu", municipality: "Cebu City", projectCode: "CA-CE" },
    ],
    description: "Premium themed subdivisions with luxury amenities and architectural excellence",
    category: "Premium Housing",
    featured: true,
  },
  {
    id: 25,
    name: "Brittany Corporation Luxury Estates",
    type: "Subdivision",
    developer: "Brittany Corporation",
    locations: [
      // Metro Manila
      { region: "Metro Manila", province: "Metro Manila", municipality: "Muntinlupa", projectCode: "BR-PH" }, // Portofino Heights
      { region: "Metro Manila", province: "Metro Manila", municipality: "Parañaque", projectCode: "BR-PR" },
      // Cavite
      { region: "Cavite", province: "Cavite", municipality: "Bacoor", projectCode: "BR-GC" }, // Georgia Club
      { region: "Cavite", province: "Cavite", municipality: "Silang", projectCode: "BR-CT" }, // Crosswinds Tagaytay
      // Laguna
      { region: "Laguna", province: "Laguna", municipality: "Sta. Rosa", projectCode: "BR-SR" },
      { region: "Laguna", province: "Laguna", municipality: "Calamba", projectCode: "BR-MH" }, // Makiling Heights Brittany
      // Rizal
      { region: "Rizal", province: "Rizal", municipality: "Antipolo", projectCode: "BR-SM" }, // Sierra Madre
      // Batangas
      { region: "Batangas", province: "Batangas", municipality: "Nasugbu", projectCode: "BR-CW" }, // Canyon Woods
      // Visayas & Mindanao
      { region: "Cebu", province: "Cebu", municipality: "Cebu City", projectCode: "BR-CE" },
      { region: "Davao", province: "Davao del Sur", municipality: "Davao City", projectCode: "BR-DV" },
      { region: "Iloilo", province: "Iloilo", municipality: "Iloilo City", projectCode: "BR-IL" },
      { region: "Baguio", province: "Benguet", municipality: "Baguio", projectCode: "BR-BG" },
    ],
    description: "Ultra-luxury themed estates with world-class amenities and exclusive lifestyle",
    category: "Luxury Housing",
    featured: true,
  },
]

// DATABASE FUNCTIONS FOR COMPLETE DEVELOPMENT LIST - UNCOMMENT ON IMPLEMENTATION
/*
export async function getAllDevelopments(): Promise<PropertyDevelopment[]> {
  try {
    const result = await db
      .select()
      .from(developments)
      .leftJoin(developers, eq(developments.developer_id, developers.id))
      .leftJoin(development_locations, eq(developments.id, development_locations.development_id))
      .leftJoin(locations, eq(development_locations.location_id, locations.id))
      .orderBy(desc(developments.created_at))
    
    // Group by development and aggregate locations
    const developmentMap = new Map()
    
    result.forEach(row => {
      const devId = row.developments.id
      if (!developmentMap.has(devId)) {
        developmentMap.set(devId, {
          id: row.developments.id,
          name: row.developments.name,
          type: row.developments.type,
          developer: row.developers.name,
          description: row.developments.description,
          category: row.developments.category,
          featured: row.developments.featured,
          locations: []
        })
      }
      
      if (row.locations) {
        developmentMap.get(devId).locations.push({
          region: row.locations.region,
          province: row.locations.province,
          municipality: row.locations.municipality,
          projectCode: row.development_locations.project_code
        })
      }
    })
    
    return Array.from(developmentMap.values())
  } catch (error) {
    console.error('Error fetching developments:', error)
    return []
  }
}

export async function getDevelopmentsByType(type: string): Promise<PropertyDevelopment[]> {
  try {
    const result = await db
      .select()
      .from(developments)
      .leftJoin(developers, eq(developments.developer_id, developers.id))
      .leftJoin(development_locations, eq(developments.id, development_locations.development_id))
      .leftJoin(locations, eq(development_locations.location_id, locations.id))
      .where(eq(developments.type, type))
      .orderBy(desc(developments.created_at))
    
    // Group and return similar to getAllDevelopments
    return processGroupedDevelopments(result)
  } catch (error) {
    console.error('Error fetching developments by type:', error)
    return []
  }
}

export async function getDevelopmentsByRegion(region: string): Promise<PropertyDevelopment[]> {
  try {
    const result = await db
      .select()
      .from(developments)
      .leftJoin(developers, eq(developments.developer_id, developers.id))
      .leftJoin(development_locations, eq(developments.id, development_locations.development_id))
      .leftJoin(locations, eq(development_locations.location_id, locations.id))
      .where(eq(locations.region, region))
      .orderBy(desc(developments.created_at))
    
    return processGroupedDevelopments(result)
  } catch (error) {
    console.error('Error fetching developments by region:', error)
    return []
  }
}
*/

export const developmentTypes = ["Township", "Condominium", "Subdivision"]
export const developmentCategories = [
  "Mixed-Use Township",
  "Luxury Township",
  "Eco Township",
  "Golf Township",
  "Urban Condominium",
  "Beach Condominium",
  "Affordable Housing",
  "Premium Housing",
  "Luxury Housing",
]
