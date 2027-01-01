<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2054 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 24) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 64, $l3);
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l2 + 24)));
F1744::run($l2, ($l2 + 48) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadI64($l2 + 8));
$l0 = (namespace\__loadI32($l2));
if ((($l3 < 1))) { goto B23; }
namespace\f64(($l2 + 48) & 0xFFFFFFFF);
B23:
namespace\__storeI32($l2 + 76, 0);
namespace\__storeI32($l2 + 72, $l0);
namespace\__storeI64($l2 + 88, $l4);
namespace\__storeI64($l2 + 80, $l5);
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l5 === 0))) { goto B35; }
$l0 = ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l0;
$l3 = (\is_int($v64 = $l5 + -11) ? $v64 : namespace\__add64($l5, -11));
if ((!((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B34; }
if ((($l5 !== 4))) { goto B33; }
if ((((namespace\__loadI32($l0)) !== 1701736302))) { goto B33; }
B35:
$l5 = 0;
if ((($l4 < 1))) { goto B32; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B32;
B34:
$t13 = ($l3 & 0xFFFFFFFF);
if ($t13 === 0) { goto B57; } elseif ($t13 === 1) { goto B56; } else { goto B57; }
B57:
if (((namespace\f21($l0, 1051181, 11)))) { goto B33; }
$l5 = 1;
if ((($l4 < 1))) { goto B32; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
goto B32;
B56:
if (((namespace\f21($l0, 1053324, 12)))) { goto B33; }
if ((($l4 < 1))) { goto B73; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B73:
$l5 = ($l1 << (8 & 63)) | 1;
goto B32;
B33:
$l5 = (F1092::run(($l2 + 72) & 0xFFFFFFFF, $l1));
if ((($l4 < 1))) { goto B32; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B32:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return $l5;
}
}
