<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1006 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
if (((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$l7 = 0;
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B11; }
if (((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B11; }
$l8 = (namespace\f720($l0, $l1, $l2));
$l9 = (namespace\f720($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2))));
$l10 = $l9 & 65535;
$t5 = (($l8 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B32; } elseif ($t5 === 1) { goto B31; } else { goto B11; }
B32:
$l2 = namespace\__add64(($l10 << (1 & 63)), $l6);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
if (((($l9 & 65535) === 1))) { goto B30; }
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B12; }
$l3 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l10 - $l2) ? $v64 : namespace\__sub64($l10, $l2))), 1)), $l2);
if ((($l3 <= -1))) { goto B28; }
$l7 = namespace\__add64($l6, ($l3 << (1 & 63)));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B29; }
$l8 = $l4 & 65535;
$l9 = (namespace\f720($l0, $l1, $l7)) & 65535;
if ((($l8 >= $l9))) { goto B54; }
$l10 = $l3;
continue 1;
B54:
if ((($l8 <= $l9))) { goto B63; }
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
B63:
break;
}
$l7 = ($l3 << (32 & 63)) | 1;
goto B11;
B31:
$l2 = namespace\__add64(((\is_int($v64 = $l10 * 6) ? $v64 : namespace\__mul64($l10, 6))), $l6);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B12; }
$l11 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l10 - $l3) ? $v64 : namespace\__sub64($l10, $l3))), 1)), $l3);
namespace\f20($l5, $l11, 0, 6, 0);
if (((((int)(((namespace\__loadI64($l5 + 8)) === 0))) === 0))) { goto B89; }
$t20 = namespace\__loadI64($l5);
$l2 = (\is_int($v64 = $l6 + $t20) ? $v64 : namespace\__add64($l6, $t20));
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B88; }
$l8 = (namespace\f720($l0, $l1, $l2));
$l7 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B87; }
$l9 = (namespace\f720($l0, $l1, $l7));
$l12 = $l4 & 65535;
if ((($l12 >= ($l8 & 65535)))) { goto B104; }
$l10 = $l11;
continue 1;
B104:
if ((($l12 > ($l9 & 65535)))) { goto B86; }
$l6 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\f45(611425496, 204);
namespace\__trap();
B89:
namespace\f45(611425496, 170);
namespace\__trap();
B88:
namespace\f45(611425496, 166);
namespace\__trap();
B87:
namespace\f45(611425496, 180);
namespace\__trap();
B86:
$l3 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B30:
$l7 = ((int)((((namespace\f720($l0, $l1, $l6)) & 65535) === ($l4 & 65535))));
goto B11;
B29:
namespace\f45(611425496, 92);
namespace\__trap();
B28:
namespace\f45(611425496, 96);
namespace\__trap();
B14:
namespace\f45(611425496, 4);
namespace\__trap();
B13:
$l7 = ((namespace\__add64(((namespace\f720($l0, $l1, $l6)) & 65535), (((($l4 - $l8) & 0xFFFFFFFF)) & 65535))) << (32 & 63)) | 1;
goto B11;
B12:
$l7 = 0;
B11:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l7;
}
}
