<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2131 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 128) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 144));
namespace\__storeI64($l3 + 296, $l4);
$l5 = (namespace\__loadI64($l3 + 136));
namespace\__storeI64($l3 + 288, $l5);
namespace\__storeI32($l3 + 284, (namespace\__loadI32($l3 + 132)));
$l1 = (namespace\__loadI32($l3 + 128));
namespace\__storeI32($l3 + 280, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l7 = ($l0 + 16) & 0xFFFFFFFF;
$l8 = ($l6) ? (($l3 + 280) & 0xFFFFFFFF) : $l1;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l8 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l9 & 255;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B52; }
$l6 = (namespace\__loadI328U($l1));
if ((($l13 === 0))) { goto B53; }
$l14 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l6 !== 92))) { goto B63; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if (((($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
B63:
break;
}
$l9 = (($l6 === $l13)) ? 0 : $l9;
$l12 = $l14;
continue 1;
B53:
$l9 = $l6;
$t9 = ($l6 + 4294967262) & 0xFFFFFFFF;
if ($t9 === 0) { goto B43; } elseif ($t9 === 1) { goto B79; } elseif ($t9 === 2) { goto B79; } elseif ($t9 === 3) { goto B79; } elseif ($t9 === 4) { goto B79; } elseif ($t9 === 5) { goto B43; } elseif ($t9 === 6) { goto B82; } elseif ($t9 === 7) { goto B81; } else { goto B80; }
B82:
$l1 = ($l11 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11)))) { goto B50; }
$l9 = 0;
$l11 = $l1;
goto B43;
B81:
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) < namespace\__s32(1)))) { goto B78; }
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l9 = 0;
goto B43;
B80:
if ((($l6 === 91))) { goto B44; }
B79:
if ((($l6 !== 93))) { goto B78; }
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > namespace\__s32(0)))) { goto B49; }
B78:
$l9 = 0;
if (($l11)) { goto B43; }
if (($l10)) { goto B43; }
if ((($l12 === 0))) { goto B43; }
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B43; }
$l9 = 0;
$l14 = (namespace\__loadI648U((($l1 + 4294967295) & 0xFFFFFFFF)));
if ((((32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B45; }
if (((((((namespace\__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0))) { goto B45; }
$l10 = 0;
$l11 = 0;
if (((($l6 & 223) !== 79))) { goto B43; }
if (((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) | 32) === 102))) { goto B131; }
$l9 = 0;
goto B45;
B131:
$l9 = 0;
$l14 = (namespace\__loadI648U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((((32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B45; }
$l10 = 0;
$l11 = 0;
if (((((((namespace\__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0))) { goto B43; }
namespace\f67(($l3 + 88) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, 0, $l12);
$l14 = (namespace\__loadI64($l3 + 104));
namespace\__storeI64($l3 + 192, $l14);
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 88)));
namespace\f65(($l3 + 64) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l3 + 80));
namespace\__storeI64($l3 + 272, $l15);
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 256, (namespace\__loadI64($l3 + 64)));
if ((($l14 < 1))) { goto B163; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B163:
if ((!(($l12 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN)))) { goto B48; }
namespace\f67(($l3 + 40) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, $l4, $l5);
$l4 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 168, $l4);
namespace\__storeI64($l3 + 160, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 40)));
if ((((namespace\__loadI64($l3 + 296)) < 1))) { goto B178; }
namespace\f64(($l3 + 280) & 0xFFFFFFFF);
B178:
namespace\f65(($l3 + 16) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 248, $l5);
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 232, (namespace\__loadI64($l3 + 16)));
if ((($l4 < 1))) { goto B192; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B192:
F2132::run($l3, ($l3 + 256) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l3 + 8));
$l4 = (namespace\__loadI64($l3));
if ((($l15 < 1))) { goto B202; }
namespace\f64(($l3 + 256) & 0xFFFFFFFF);
B202:
if (((($l4 & 255) !== 1))) { goto B207; }
F2133::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
if ((($l5 < 1))) { goto B211; }
namespace\f64(($l3 + 232) & 0xFFFFFFFF);
B211:
if ((((namespace\__loadI328U($l3 + 200)) === 0))) { goto B47; }
namespace\__storeI32($l0 + 12, ($l14 & 0xFFFFFFFF));
namespace\__storeI32($l0 + 8, (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 216)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 224)));
goto B51;
B207:
$l1 = 0;
if ((($l5 < 1))) { goto B46; }
namespace\f64(($l3 + 232) & 0xFFFFFFFF);
goto B46;
B52:
F2132::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 120));
$l4 = (namespace\__loadI64($l3 + 112));
if ((((namespace\__loadI64($l3 + 296)) < 1))) { goto B240; }
namespace\f64(($l3 + 280) & 0xFFFFFFFF);
B240:
if (((($l4 & 255) !== 1))) { goto B47; }
namespace\__zero24($l7);
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI6432($l0 + 8, (($l4 >> 32) & 4294967295));
B51:
$l1 = 1;
goto B46;
B50:
namespace\f45(497666032, 82);
namespace\__trap();
B49:
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l9 = 0;
goto B43;
B48:
namespace\f45(497666032, 205);
namespace\__trap();
B47:
$l1 = 0;
B46:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 304) & 0xFFFFFFFF;
return;
B45:
$l10 = 0;
$l11 = 0;
goto B43;
B44:
$l1 = ($l10 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10)))) { goto B42; }
$l9 = 0;
$l10 = $l1;
B43:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
B42:
break;
}
namespace\f45(497666032, 104);
namespace\__trap();
}
}
