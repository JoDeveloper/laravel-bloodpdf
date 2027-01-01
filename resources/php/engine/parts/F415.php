<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F415 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
if (((($l2 & 255) === 0))) { goto B10; }
F784::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l5 + 24)) !== 1))) { goto B10; }
$l7 = (namespace\__loadF64($l5 + 40));
$l8 = (namespace\__loadF64($l5 + 32));
$l2 = (namespace\__loadI32($l5 + 28));
$l1 = (namespace\__loadI32($l0 + 3208));
if ((($l2 > $l1))) { goto B21; }
if ((($l2 !== $l1))) { goto B10; }
$t9 = namespace\__loadF64($l0 + 3144);
if (((((int)(($l8 > ($t9 + (0.01))))) === 0))) { goto B10; }
B21:
namespace\__storeI32($l0 + 3208, $l2);
$t11 = namespace\__loadI64($l0 + 2648);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = ((namespace\__loadI32($l0 + 2640)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l5, (namespace\__loadI64((($l6 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l5 + 8, (namespace\__loadI64((($l6 + 576) & 0xFFFFFFFF))));
$l9 = (namespace\__loadI64((($l6 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l5 + 16, $l9);
if ((($l9 > 0))) { goto B48; }
if ((($l9 !== -5764607523034234880))) { goto B47; }
B48:
namespace\f73($l5);
B47:
$l2 = ($l0 + 2688) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B57; }
namespace\f64($l2);
B57:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l5)));
namespace\__storeF64($l0 + 3144, $l8);
$l2 = 0;
$t24 = namespace\__loadF64($l0 + 3152);
if (((((int)(($l8 <= ($t24 + (0.5))))) === 0))) { goto B71; }
$l2 = (int)(((namespace\__loadI64((($l6 + 600) & 0xFFFFFFFF))) === 0));
B71:
namespace\__storeI328($l0 + 3254, $l2);
$l10 = 0.0;
$l3 = $l3 - $l7;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B80; }
$l10 = $l3;
if ((($l3 != (0.0)))) { goto B80; }
$l10 = 0.0;
B80:
$l6 = 1;
if (($l2)) { goto B10; }
$l6 = 1;
if (((F416::run($l4)) & 1)) { goto B10; }
$t32 = namespace\f414($l0);
if (((((int)(($l10 > ($t32 + (0.02))))) === 0))) { goto B96; }
F417::run($l0);
goto B10;
B96:
if (((((int)(($l10 > (0.0)))) === 0))) { goto B10; }
namespace\__storeF64($l0 + 3144, $l10 + $l8);
B10:
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
B9:
namespace\f48(396281408, 44);
namespace\__trap();
}
}
