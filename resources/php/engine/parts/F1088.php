<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1088 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 72) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 88));
namespace\__storeI64($l3 + 136, $l4);
$l5 = (namespace\__loadI64($l3 + 80));
namespace\__storeI64($l3 + 128, $l5);
namespace\__storeI32($l3 + 124, (namespace\__loadI32($l3 + 76)));
$l1 = (namespace\__loadI32($l3 + 72));
namespace\__storeI32($l3 + 120, $l1);
F284::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 112, $l6);
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l3 + 96, (namespace\__loadI64($l3 + 48)));
F1118::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l3 + 32)) !== 0))) { goto B35; }
$l7 = (namespace\__loadI64($l3 + 40));
if ((($l6 < 1))) { goto B41; }
namespace\f64(($l3 + 96) & 0xFFFFFFFF);
B41:
$l6 = (namespace\__loadI64($l2 + 16));
$t12 = namespace\__loadI64($l2 + 8);
$l8 = namespace\__add64($l7, ((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t12));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B34; }
namespace\f45(787935644, 15);
namespace\__trap();
B35:
if ((($l6 < 1))) { goto B55; }
namespace\f64(($l3 + 96) & 0xFFFFFFFF);
B55:
$l2 = 0;
if ((($l4 < 1))) { goto B32; }
goto B33;
B34:
$l2 = (int)(($l4 < -6917529027641081856));
$l6 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l2 = ((($l2) ? (($l3 + 120) & 0xFFFFFFFF) : $l1) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l8;
$l1 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B72; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(1)))) { goto B72; }
$t19 = ((namespace\__loadI328U($l2)) + 4294967256) & 0xFFFFFFFF;
if ($t19 === 0) { goto B81; } elseif ($t19 === 1) { goto B80; } else { goto B79; }
B81:
$l9 = ($l1 + 1) & 0xFFFFFFFF;
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < ($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1)))) { goto B70; }
$l1 = $l9;
goto B79;
B80:
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B71; }
B79:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B72:
if ((($l1 === 0))) { goto B71; }
$l2 = 0;
if ((($l4 >= 1))) { goto B33; }
goto B32;
B71:
namespace\f67(($l3 + 8) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l8, $l7);
$l2 = (namespace\__loadI32($l3 + 8));
$l1 = (namespace\__loadI32($l3 + 12));
$l7 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 12, $l1);
namespace\__storeI32($l0 + 8, $l2);
$l2 = 1;
if ((($l4 >= 1))) { goto B33; }
goto B32;
B70:
namespace\f45(787935644, 47);
namespace\__trap();
B33:
namespace\f64(($l3 + 120) & 0xFFFFFFFF);
B32:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
