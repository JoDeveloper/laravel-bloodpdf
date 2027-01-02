<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F668 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B15; }
$l7 = (namespace\__loadI32($l0 + 2688));
$l8 = ($l7 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI32($l8 + 88)))) { goto B15; }
$t5 = namespace\__loadI64($l0 + 2872);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B14; }
$l9 = ($l2 + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B13; }
$l2 = ((namespace\__loadI32($l0 + 2864)) + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadF64($l2 + 864));
$l11 = (1.0) - $l10;
$t10 = namespace\__loadF64($l2 + 816);
$l12 = $l11 * $t10;
$l11 = (namespace\__loadF64($l2 + 808)) * $l11;
$l13 = (namespace\__loadF64($l8 + 24));
$l14 = (namespace\__loadF64($l8 + 16));
if ((((namespace\__loadI64($l0 + 2704)) !== 0))) { goto B46; }
namespace\__store24($l5 + 8, 0, $l6, $l7);
F757::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 3799148649);
$l7 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 2688, (namespace\__loadI64($l5 + 24)), $l6, $l7);
B46:
$l0 = ($l7 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l14);
namespace\__storeF64($l0 + 8, ($l4 * $l10) + $l12);
namespace\__storeF64($l0, ($l3 * $l10) + $l11);
namespace\__storeI32($l0 + 88, $l9);
B15:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B14:
namespace\f48(1899574324, 24);
namespace\__trap();
B13:
namespace\f45(1899574324, 46);
namespace\__trap();
}
}
