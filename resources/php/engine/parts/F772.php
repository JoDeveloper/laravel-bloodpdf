<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l4 + 264);
$l7 = $l0;
if ((!(($l7 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B5; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l4 + 256)) + ((($l0 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B11; }
$l7 = ($l1 << (32 & 63)) | $l7;
goto B10;
B11:
if (((($l2 & 1) === 0))) { goto B20; }
if (($l3 & 1)) { goto B19; }
B20:
F497::run(($l6 + 104) & 0xFFFFFFFF, $l4, $l0);
if (($l2 & 1)) { goto B27; }
namespace\__storeI64($l6 + 2807, 0);
namespace\__storeI64($l6 + 2800, 0);
namespace\__storeI64($l6 + 864, 0);
namespace\__storeI64($l6 + 872, 0);
B27:
if (($l3 & 1)) { goto B35; }
namespace\__storeI64($l6 + 2839, 0);
namespace\__storeI64($l6 + 2832, 0);
namespace\__storeI64($l6 + 880, 0);
namespace\__storeI64($l6 + 888, 0);
B35:
$l0 = (F139::run($l4, ($l6 + 104) & 0xFFFFFFFF));
B19:
$t10 = namespace\__loadI64($l5 + 136);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B4; }
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6 + 16, 0);
namespace\__storeI64($l6 + 24, 0);
namespace\__storeI64($l6 + 32, 0);
$l4 = ((namespace\__loadI32($l5 + 128)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l6 + 96, (namespace\__loadF64($l4 + 88)));
namespace\__storeF64($l6 + 80, (namespace\__loadF64($l4 + 72)));
namespace\__storeF64($l6 + 64, (namespace\__loadF64($l4 + 56)));
namespace\__storeF64($l6 + 48, (namespace\__loadF64($l4 + 40)));
$t17 = namespace\__loadF64($l4 + 80);
$l1 = $l3 & 1;
namespace\__storeF64($l6 + 88, ($l1) ? $t17 : (0.0));
$t18 = namespace\__loadF64($l4 + 64);
$l2 = $l2 & 1;
namespace\__storeF64($l6 + 72, ($l2) ? $t18 : (0.0));
$t19 = namespace\__loadF64($l4 + 48);
namespace\__storeF64($l6 + 56, ($l1) ? $t19 : (0.0));
$t20 = namespace\__loadF64($l4 + 32);
namespace\__storeF64($l6 + 40, ($l2) ? $t20 : (0.0));
$l7 = ((F144::run($l5, ($l6 + 8) & 0xFFFFFFFF)) << (32 & 63)) | $l0;
B10:
$__bloodpdfEngineG0 = ($l6 + 3232) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B5:
namespace\f48(1605498479, 2);
namespace\__trap();
B4:
namespace\f48(1605498479, 66);
namespace\__trap();
}
}
