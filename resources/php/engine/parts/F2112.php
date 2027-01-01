<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2112 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 200, (namespace\__loadI64($l0 + 4312)));
namespace\__storeI64($l6 + 192, (namespace\__loadI64($l0 + 4304)));
namespace\__storeI64($l6 + 184, (namespace\__loadI64($l0 + 4296)));
F1016::run(($l6 + 184) & 0xFFFFFFFF);
namespace\__storeI64($l6 + 176, (namespace\__loadI64($l0 + 2928)));
namespace\__storeI64($l6 + 168, (namespace\__loadI64($l0 + 2904)));
namespace\__storeI64($l6 + 160, (namespace\__loadI64($l0 + 2880)));
namespace\__storeI64($l6 + 152, (namespace\__loadI64($l0 + 2856)));
namespace\__storeI64($l6 + 144, (namespace\__loadI64($l0 + 3008)));
namespace\__storeI64($l6 + 136, (namespace\__loadI64($l0 + 3000)));
namespace\__storeI64($l6 + 128, (namespace\__loadI64($l0 + 2992)));
$l7 = (namespace\__loadI32($l0 + 4632));
$l8 = (namespace\__loadI32($l0 + 4628));
$l9 = (namespace\__loadI64($l0 + 4112));
$l10 = (namespace\__loadI64($l0 + 4208));
$l11 = (namespace\__loadI64($l0 + 4232));
$l12 = (namespace\__loadI64($l0 + 4184));
$l13 = (namespace\__loadI32($l0 + 4668));
namespace\__storeI32($l0 + 4668, $l2);
$l14 = (namespace\__loadI328U($l0 + 4694));
namespace\__storeI328($l0 + 4694, 1);
$l15 = 0;
$t18 = namespace\__loadI64($l0 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B54; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B54:
$t22 = namespace\__loadI64($l0 + 736);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B62; }
$l16 = ($l0 + 4296) & 0xFFFFFFFF;
$l15 = ((namespace\__loadI32($l0 + 728)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l15 + 336) & 0xFFFFFFFF))))) { goto B69; }
if ((((namespace\__loadI328U((($l15 + 1488) & 0xFFFFFFFF))) === 0))) { goto B68; }
B69:
namespace\__storeI328($l6 + 16, 0);
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6, 0);
F917::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0, $l6);
goto B67;
B68:
F298::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0);
B67:
namespace\__storeI328($l0 + 4694, $l14);
namespace\__storeI32($l0 + 4668, $l13);
$t29 = namespace\__loadI32($l0 + 4296);
$t30 = namespace\__loadI64($l0 + 4304);
$t31 = namespace\__loadI64($l0 + 4312);
F302::run($t29, $t30, $t31);
namespace\__storeI32($l0 + 4632, $l7);
namespace\__storeI32($l0 + 4628, $l8);
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l6 + 200)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l6 + 192)));
namespace\__storeI64($l16, (namespace\__loadI64($l6 + 184)));
F171::run(($l0 + 4200) & 0xFFFFFFFF, $l10);
F171::run(($l0 + 4224) & 0xFFFFFFFF, $l11);
F518::run(($l0 + 4176) & 0xFFFFFFFF, $l12);
F504::run(($l0 + 4104) & 0xFFFFFFFF, $l9);
F503::run(($l0 + 2776) & 0xFFFFFFFF, ($l6 + 128) & 0xFFFFFFFF);
$l4 = (namespace\__loadF64($l6 + 48));
$t36 = namespace\__loadI32($l6 + 56);
$t37 = namespace\__loadI64($l6 + 64);
$t38 = namespace\__loadI64($l6 + 72);
namespace\f456($t36, $t37, $t38);
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B62:
namespace\f48(1627053224, 54);
namespace\__trap();
}
}
