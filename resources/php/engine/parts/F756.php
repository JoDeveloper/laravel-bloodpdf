<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F756 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI32($l1 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
F87::run(($l6 + 64) & 0xFFFFFFFF, $l1, $l5);
$l3 = ($l3 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l3 + 3128));
$l5 = 0;
$t4 = ((namespace\__loadI328U($l1 + 106)) + 4294967292) & 0xFFFFFFFF;
if ($t4 === 0) { goto B23; } elseif ($t4 === 1) { goto B22; } elseif ($t4 === 2) { goto B21; } else { goto B22; }
B23:
if (((((((namespace\__loadI328U((($l3 + 3062) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B22; }
$t8 = (namespace\__loadI328U($l3 + 3094));
if ($t8 === 0) { goto B34; } elseif ($t8 === 1) { goto B33; } elseif ($t8 === 2) { goto B32; } elseif ($t8 === 3) { goto B31; } else { goto B34; }
B34:
$l5 = (int)(((namespace\__loadI328U($l3 + 3095)) === 2));
goto B22;
B33:
$l5 = (int)(((namespace\__loadI328U($l3 + 3095)) === 2));
$l7 = (int)(($l7 === 0));
goto B22;
B32:
$t11 = namespace\__loadI328U($l3 + 3095);
$l7 = $l7 ^ ((int)(($t11 === 2)));
goto B22;
B31:
$t12 = namespace\__loadI328U($l3 + 3095);
$l7 = $l7 ^ ((int)(($t12 === 2)));
$l5 = 1;
B22:
$l3 = ($l6 + 64) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l6 + 80));
$l9 = $l8;
$l10 = (namespace\__loadF64($l6 + 88));
$l11 = $l10;
goto B20;
B21:
$l3 = ((namespace\__loadI328U($l3 + 3103))) ? $l1 : (($l6 + 64) & 0xFFFFFFFF);
$l10 = (namespace\__loadF64($l3 + 24));
$l8 = (namespace\__loadF64($l3 + 16));
$l11 = (namespace\__loadF64($l1 + 24));
$l9 = (namespace\__loadF64($l1 + 16));
$l5 = 0;
B20:
$l12 = (namespace\__loadF64($l3 + 8));
namespace\__storeF64($l6 + 8, $l12);
$l13 = (namespace\__loadF64($l3));
namespace\__storeF64($l6, $l13);
namespace\__storeF64($l6 + 24, $l12 + $l10);
namespace\__storeF64($l6 + 16, $l13 + $l8);
F602::run(($l6 + 32) & 0xFFFFFFFF, $l2, $l6);
namespace\__storeF64($l0 + 40, $l11);
namespace\__storeF64($l0 + 32, $l9);
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
$t26 = namespace\__loadF64($l6 + 72);
$t27 = namespace\__loadF64($l6 + 88);
$t28 = namespace\__loadF64($l6 + 56);
$t29 = namespace\__loadF64((($l5) ? (($l6 + 32) & 0xFFFFFFFF) : (($l6 + 64) & 0xFFFFFFFF)) + 8);
namespace\__storeF64($l0 + 56, (($l5) ? ($t26 + $t27) : $t28) - $t29);
$t30 = namespace\__loadF64($l6 + 64);
$t31 = namespace\__loadF64($l6 + 80);
$t32 = namespace\__loadF64($l6 + 48);
$t33 = namespace\__loadF64((($l7) ? (($l6 + 32) & 0xFFFFFFFF) : (($l6 + 64) & 0xFFFFFFFF)));
namespace\__storeF64($l0 + 48, (($l7) ? ($t30 + $t31) : $t32) - $t33);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
return;
B10:
namespace\f48(478882705, 1);
namespace\__trap();
}
}
