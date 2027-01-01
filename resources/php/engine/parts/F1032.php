<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1032 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 88) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 152, $l5);
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 88)));
F887::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 80));
$l7 = (namespace\__loadI64($l4 + 72));
$l8 = (namespace\__loadI32($l4 + 68));
$l9 = (namespace\__loadI32($l4 + 64));
if ((($l5 < 1))) { goto B27; }
namespace\f64(($l4 + 136) & 0xFFFFFFFF);
B27:
namespace\__storeI32($l4 + 220, $l8);
namespace\__storeI32($l4 + 216, $l9);
namespace\__storeI64($l4 + 232, $l6);
namespace\__storeI64($l4 + 224, $l7);
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if ((($l7 !== 6))) { goto B37; }
if (((namespace\f21(($l8) ? (($l4 + 216) & 0xFFFFFFFF) : $l9, 1056004, 6)))) { goto B37; }
if ((($l6 < 1))) { goto B45; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B45:
namespace\__storeI3216($l0 + 3050, 257);
namespace\__storeI64($l0 + 2816, 4608533498688228557);
$l9 = 1;
goto B36;
B37:
if (((((namespace\f888(($l4 + 216) & 0xFFFFFFFF, 1247288)) & 1) === 0))) { goto B57; }
$l6 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B56; }
namespace\f67(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 0, $l6);
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 128, $l6);
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B72; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B72:
F890::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 16));
$l7 = (namespace\__loadI64($l4 + 8));
if ((($l6 < 1))) { goto B83; }
namespace\f64(($l4 + 112) & 0xFFFFFFFF);
B83:
$l9 = 0;
if ((($l7 !== 1))) { goto B36; }
$l10 = \unpack('e', \pack('q', $l5))[1];
if ((($l10 < (0.0)))) { goto B36; }
namespace\__storeI3216($l0 + 3050, 0);
namespace\__storeF64($l0 + 2816, $l2 * (namespace\__fdiv($l10, (100.0))));
$l9 = 1;
goto B36;
B57:
F890::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 48)) !== 1))) { goto B100; }
$l6 = (namespace\__loadI64($l4 + 56));
$l2 = \unpack('e', \pack('q', $l6))[1];
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B107; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B107:
if ((($l2 < (0.0)))) { goto B55; }
$l9 = 1;
namespace\__storeI3216($l0 + 3050, 1);
namespace\__storeI64($l0 + 2816, $l6);
goto B36;
B100:
$l9 = (namespace\f888(($l4 + 216) & 0xFFFFFFFF, 1245032));
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B122; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B122:
if (((($l9 & 1) === 0))) { goto B128; }
F889::run(($l4 + 192) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l4 + 192)) === 0))) { goto B128; }
if (((namespace\__loadI328U($l4 + 208)) & 1)) { goto B128; }
$l2 = (namespace\__loadF64($l4 + 200));
if ((($l2 < (0.0)))) { goto B55; }
$l9 = 1;
namespace\__storeI3216($l0 + 3050, 1);
namespace\__storeF64($l0 + 2816, $l2);
goto B36;
B128:
$t41 = namespace\__loadF64($l3 + 8);
$t42 = namespace\__loadF64($l3 + 16);
$t43 = namespace\__loadF64($l3 + 24);
$t44 = namespace\__loadF64($l3 + 40);
$t45 = namespace\__loadF64($l3 + 64);
$t46 = namespace\__loadF64($l3 + 72);
$t47 = namespace\__loadF64($l3 + 80);
$t48 = namespace\__loadF64($l3 + 88);
F1239::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l2, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, 0.0, 0.0);
if ((((namespace\__loadI328U($l4 + 160)) !== 1))) { goto B55; }
$l9 = 0;
if ((((namespace\__loadI328U($l4 + 184)) !== 1))) { goto B36; }
$l2 = (namespace\__loadF64($l4 + 168));
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B36; }
namespace\__storeI3216($l0 + 3050, 0);
namespace\__storeF64($l0 + 2816, $l2);
$l9 = 1;
goto B36;
B56:
namespace\f45(15334626, 36);
namespace\__trap();
B55:
$l9 = 0;
B36:
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return $l9;
}
}
