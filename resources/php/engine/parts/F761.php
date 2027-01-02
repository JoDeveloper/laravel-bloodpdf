<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F761 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeF64($l0 + 3376, (namespace\__loadF64($l1 + 224)));
namespace\__storeF64($l0 + 3384, (namespace\__loadF64($l1 + 232)));
$l3 = (namespace\__loadF64($l1 + 208));
if (((((int)(($l3 > (0.0)))) === 0))) { goto B14; }
if (((((namespace\__loadI328U($l1 + 264)) & 1) === 0))) { goto B14; }
$t6 = namespace\f440($l0);
if (((((int)(($l3 > ($t6 + (0.02))))) === 0))) { goto B22; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B22; }
F453::run($l0);
B22:
namespace\__storeI328($l0 + 3494, 0);
namespace\__storeF64($l0 + 3368, (namespace\__loadF64($l0 + 3368)) + $l3);
B14:
$l4 = 4294967295;
$t11 = namespace\__loadI64($l0 + 2352);
$l5 = (namespace\__loadI32($l1 + 96));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B36; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l5 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B36:
$l6 = (namespace\__loadF64($l1 + 160));
$t17 = namespace\__loadF64($l1);
$l5 = (namespace\__loadI32($l1 + 256));
$l7 = (namespace\__loadF64($l1 + 184));
F682::run($l0, $l4, $l6 + $t17, $l5, $l7);
if ((((namespace\__loadI328U($l1 + 268)) !== 1))) { goto B54; }
$l4 = $l5;
if ((((namespace\__loadI328U($l1 + 269)) !== 1))) { goto B59; }
F762::run(($l2 + 8) & 0xFFFFFFFF, ($l0 + 3224) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l2 + 8)))) { goto B64; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 264) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 248);
$l4 = (namespace\__loadI32($l2 + 500));
$l4 = (($l4 > $l5)) ? $l4 : $l5;
F763::run(($l2 + 264) & 0xFFFFFFFF);
goto B59;
B64:
$l4 = $l5;
B59:
$t27 = namespace\__loadI64($l1 + 192);
$t28 = namespace\__loadI32($l1 + 112);
$l8 = (namespace\__loadI64($l1 + 120));
$t30 = namespace\__loadF64($l1 + 200);
$t31 = namespace\__loadI328U($l1 + 265);
$t32 = namespace\__loadF64($l1 + 216);
$t33 = namespace\__loadI328U($l1 + 267);
F764::run($l0, $l1, $l6, $l5, $l7, $t27, (($l8 === 0)) ? 1299584 : $t28, $l8, $t30, $l3, $t31, $t32, $t33, $l4);
B54:
if ((((namespace\__loadI328U($l1 + 271)) !== 1))) { goto B87; }
namespace\__storeI32($l0 + 3456, (namespace\__loadI32($l1 + 260)));
namespace\__storeF64($l0 + 3400, (namespace\__loadF64($l1 + 240)));
namespace\__storeF64($l0 + 3408, (namespace\__loadF64($l1 + 248)));
B87:
$l4 = (namespace\__loadI328U($l1 + 270));
F765::run($l1);
if ((($l4 !== 1))) { goto B101; }
$l1 = (namespace\__loadI32($l0 + 3472));
if ((($l1 === 0))) { goto B101; }
namespace\__storeI32($l0 + 3472, ($l1 + 4294967295) & 0xFFFFFFFF);
B101:
$__bloodpdfEngineG0 = ($l2 + 512) & 0xFFFFFFFF;
}
}
