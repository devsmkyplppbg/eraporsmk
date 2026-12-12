import { AppContentLayoutNav as Nav } from './enums.js'

export function resolveNavLayout(saved, roles, compact, fallback) {
  if (saved === Nav.Vertical || saved === Nav.Horizontal) return saved
  if (roles?.includes('Administrator') || roles?.includes('Super Administrator'))
    return compact ? Nav.Vertical : Nav.Horizontal

  return fallback
}
