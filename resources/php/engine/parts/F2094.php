<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2094 {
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
$l16 = 0;
$l17 = 0;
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
$l9 = ($l8 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l13 & 0xFFFFFFFF);
$l14 = $l10 & 255;
$l4 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B55; }
$l15 = ($l8 + $l1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI328U($l15));
if ((($l14 === 0))) { goto B56; }
$l16 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l6 !== 92))) { goto B67; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if (((($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
B67:
break;
}
$l10 = (($l6 === $l14)) ? 0 : $l10;
$l13 = $l16;
continue 1;
B56:
$l10 = $l6;
$t9 = ($l6 + 4294967262) & 0xFFFFFFFF;
if ($t9 === 0) { goto B46; } elseif ($t9 === 1) { goto B83; } elseif ($t9 === 2) { goto B83; } elseif ($t9 === 3) { goto B83; } elseif ($t9 === 4) { goto B83; } elseif ($t9 === 5) { goto B46; } elseif ($t9 === 6) { goto B86; } elseif ($t9 === 7) { goto B85; } else { goto B84; }
B86:
$l1 = ($l12 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12)))) { goto B53; }
$l10 = 0;
$l12 = $l1;
goto B46;
B85:
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < namespace\__s32(1)))) { goto B82; }
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
goto B46;
B84:
if ((($l6 === 91))) { goto B47; }
B83:
if ((($l6 !== 93))) { goto B82; }
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(0)))) { goto B52; }
B82:
$l10 = 0;
if (($l12)) { goto B46; }
if (($l11)) { goto B46; }
if ((($l13 === 0))) { goto B46; }
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B46; }
$l10 = 0;
$l16 = (namespace\__loadI648U((($l15 + 4294967295) & 0xFFFFFFFF)));
if ((((32 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B48; }
if (((((((namespace\__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1) === 0))) { goto B48; }
$l11 = 0;
$l12 = 0;
if (((($l6 & 223) !== 79))) { goto B46; }
if (((((namespace\__loadI328U((($l9 + $l1) & 0xFFFFFFFF))) | 32) === 102))) { goto B135; }
$l10 = 0;
goto B48;
B135:
$l10 = 0;
$l16 = (namespace\__loadI648U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((((32 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B48; }
$l11 = 0;
$l12 = 0;
if (((((((namespace\__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1) === 0))) { goto B46; }
namespace\f67(($l3 + 88) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, 0, $l13);
$l16 = (namespace\__loadI64($l3 + 104));
namespace\__storeI64($l3 + 192, $l16);
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 88)));
namespace\f65(($l3 + 64) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l3 + 80));
namespace\__storeI64($l3 + 272, $l17);
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 256, (namespace\__loadI64($l3 + 64)));
if ((($l16 < 1))) { goto B167; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B167:
if ((!(($l13 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN)))) { goto B51; }
namespace\f67(($l3 + 40) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF, $l4, $l5);
$l4 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 168, $l4);
namespace\__storeI64($l3 + 160, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 40)));
if ((((namespace\__loadI64($l3 + 296)) < 1))) { goto B182; }
namespace\f64(($l3 + 280) & 0xFFFFFFFF);
B182:
namespace\f65(($l3 + 16) & 0xFFFFFFFF, ($l3 + 152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 248, $l5);
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 232, (namespace\__loadI64($l3 + 16)));
if ((($l4 < 1))) { goto B196; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B196:
F2095::run($l3, ($l3 + 256) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l3 + 8));
$l4 = (namespace\__loadI64($l3));
if ((($l17 < 1))) { goto B206; }
namespace\f64(($l3 + 256) & 0xFFFFFFFF);
B206:
if (((($l4 & 255) !== 1))) { goto B211; }
F2096::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
if ((($l5 < 1))) { goto B215; }
namespace\f64(($l3 + 232) & 0xFFFFFFFF);
B215:
if ((((namespace\__loadI328U($l3 + 200)) === 0))) { goto B50; }
namespace\__storeI32($l0 + 12, ($l16 & 0xFFFFFFFF));
namespace\__storeI32($l0 + 8, (((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 216)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 224)));
goto B54;
B211:
$l1 = 0;
if ((($l5 < 1))) { goto B49; }
namespace\f64(($l3 + 232) & 0xFFFFFFFF);
goto B49;
B55:
F2095::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 120));
$l4 = (namespace\__loadI64($l3 + 112));
if ((((namespace\__loadI64($l3 + 296)) < 1))) { goto B244; }
namespace\f64(($l3 + 280) & 0xFFFFFFFF);
B244:
if (((($l4 & 255) !== 1))) { goto B50; }
namespace\__zero24($l7);
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI6432($l0 + 8, (($l4 >> 32) & 4294967295));
B54:
$l1 = 1;
goto B49;
B53:
namespace\f45(497666032, 82);
namespace\__trap();
B52:
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
goto B46;
B51:
namespace\f45(497666032, 205);
namespace\__trap();
B50:
$l1 = 0;
B49:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 304) & 0xFFFFFFFF;
return;
B48:
$l11 = 0;
$l12 = 0;
goto B46;
B47:
$l1 = ($l11 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11)))) { goto B45; }
$l10 = 0;
$l11 = $l1;
B46:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B45:
break;
}
namespace\f45(497666032, 104);
namespace\__trap();
}
}
