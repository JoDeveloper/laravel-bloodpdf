<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F786 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 3248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64($l4 + 264));
$l8 = $l0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B6; }
$l9 = (namespace\__loadI32($l4 + 256));
if ((((namespace\__loadI328U((($l9 + ((($l0 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B13; }
$l8 = ($l1 << (32 & 63)) | $l8;
goto B12;
B13:
if (((($l2 & 1) === 0))) { goto B23; }
if (($l3 & 1)) { goto B22; }
B23:
F554::run(($l6 + 96) & 0xFFFFFFFF, $l9, $l7, $l0);
if (($l2 & 1)) { goto B30; }
namespace\__storeI64($l6 + 2823, 0);
namespace\__storeI64($l6 + 2816, 0);
namespace\__storeI64($l6 + 856, 0);
namespace\__storeI64($l6 + 864, 0);
B30:
if (($l3 & 1)) { goto B38; }
namespace\__storeI64($l6 + 2855, 0);
namespace\__storeI64($l6 + 2848, 0);
namespace\__storeI64($l6 + 872, 0);
namespace\__storeI64($l6 + 880, 0);
B38:
$l0 = (F134::run($l4, ($l6 + 96) & 0xFFFFFFFF));
B22:
$t10 = namespace\__loadI64($l5 + 136);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B5; }
namespace\__storeI64($l6, 0);
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6 + 16, 0);
namespace\__storeI64($l6 + 24, 0);
$l4 = ((namespace\__loadI32($l5 + 128)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l6 + 88, (namespace\__loadF64($l4 + 88)));
namespace\__storeF64($l6 + 72, (namespace\__loadF64($l4 + 72)));
namespace\__storeF64($l6 + 56, (namespace\__loadF64($l4 + 56)));
namespace\__storeF64($l6 + 40, (namespace\__loadF64($l4 + 40)));
$t17 = namespace\__loadF64($l4 + 80);
$l1 = $l3 & 1;
namespace\__storeF64($l6 + 80, ($l1) ? $t17 : (0.0));
$t18 = namespace\__loadF64($l4 + 64);
$l2 = $l2 & 1;
namespace\__storeF64($l6 + 64, ($l2) ? $t18 : (0.0));
$t19 = namespace\__loadF64($l4 + 48);
namespace\__storeF64($l6 + 48, ($l1) ? $t19 : (0.0));
$t20 = namespace\__loadF64($l4 + 32);
namespace\__storeF64($l6 + 32, ($l2) ? $t20 : (0.0));
$l8 = ((F140::run($l5, $l6)) << (32 & 63)) | $l0;
B12:
$__bloodpdfEngineG0 = ($l6 + 3248) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
B6:
namespace\f48(1605498479, 2);
namespace\__trap();
B5:
namespace\f48(1605498479, 66);
namespace\__trap();
}
}
