---
paths:
  - 'app/Models/**'
---

# Models

## Casts con la propiedad $casts
Define los casts del modelo con la propiedad `protected $casts = [...]`, no con el método `casts()`. Mantén este estilo en todos los modelos.

## Accessors y mutators con métodos mágicos legacy
Usa el estilo legacy `getXxxAttribute()` / `setXxxAttribute()` para accessors y mutators, no la clase `Attribute`. Repítelo en los modelos nuevos.

## Borrado = desactivación con is_active
Los registros no se eliminan: se desactivan con `is_active = false`. No existe SoftDeletes en modelos ni columnas `deleted_at` en migraciones. El borrado físico es una excepción reservada a admin.
