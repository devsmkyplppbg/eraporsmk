// Pertahankan urutan periode dan peran dari API, termasuk penugasan pada semester lama.
export function groupRolesByPeriod(permissions, roles) {
  const periods = Object.create(null)

  for (const { name: period, pivot: { role_id: id } } of permissions) {
    const group = periods[period] ??= []
    const role = roles.find(item => item.id === id)

    group.push(role ?? { id, display_name: 'Peran tidak dikenal' })
  }

  return periods
}
