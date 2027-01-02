<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1112 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 72) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 160, $l3);
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 72)));
F284::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI32($l2 + 52));
$l6 = (namespace\__loadI32($l2 + 48));
if ((($l3 < 1))) { goto B25; }
namespace\f64(($l2 + 144) & 0xFFFFFFFF);
B25:
namespace\__storeI64($l2 + 184, $l4);
namespace\__storeI64($l2 + 176, $l5);
namespace\__storeI32($l2 + 172, $l1);
namespace\__storeI32($l2 + 168, $l6);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 128, 118);
namespace\__storeI32($l2 + 120, 1085930);
namespace\__storeI32($l2 + 124, 0);
$l1 = (namespace\f63(($l2 + 120) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { goto B40; }
$l5 = 1;
if ((($l4 < 1))) { goto B46; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B46:
$l4 = 4641240890982006784;
if ((($l1 >= 8))) { goto B39; }
$l4 = (namespace\__loadI64((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1223680));
goto B39;
B40:
if (((((namespace\f923(($l2 + 168) & 0xFFFFFFFF, 1247528)) & 1) === 0))) { goto B59; }
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l3 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B38; }
namespace\f67(($l2 + 24) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, 0, $l3);
$l5 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 112, $l5);
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 24)));
if ((($l4 < 1))) { goto B75; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B75:
F925::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 16));
$l3 = (namespace\__loadI64($l2 + 8));
if ((($l5 < 1))) { goto B85; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B85:
$l5 = 1;
if ((($l3 !== 1))) { goto B58; }
if (((((int)(((\unpack('e', \pack('q', $l4))[1]) >= (0.0)))) === 0))) { goto B58; }
goto B39;
B59:
if ((($l4 < 1))) { goto B58; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B58:
$l5 = 0;
$l4 = 0;
B39:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 192) & 0xFFFFFFFF;
return;
B38:
namespace\f45(182148072, 37);
namespace\__trap();
}
}
