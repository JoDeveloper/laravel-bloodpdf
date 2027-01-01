<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1417 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = (namespace\__loadI64($l5 + 8));
if ((!((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B25; }
$t2 = namespace\__loadF64($l3 + 8);
$l9 = (namespace\__loadF64($l3 + 24));
$l10 = ($l4 - $t2) - $l9;
$l11 = (namespace\__loadI328U($l5 + 65));
if ((($l11 !== 1))) { goto B35; }
$l12 = (namespace\__loadF64($l5 + 48));
$l13 = (namespace\__loadF64($l5 + 32));
$l14 = $l12 - $l13;
$l15 = (namespace\__loadF64($l5 + 56));
$l16 = (namespace\__loadF64($l5 + 40));
if ((((F907::run($l14, $l15 - $l16)) < (1.0E-6)))) { goto B25; }
$l15 = $l4 - $l15;
$l16 = $l4 - $l16;
goto B34;
B35:
$l17 = (namespace\__loadI328U($l5 + 66));
$l18 = ($l17 + 4294967295) & 0xFFFFFFFF;
if (((($l18 & 255) < 4))) { goto B57; }
$l4 = (namespace\__loadF64($l5 + 24)) * (0.017453292519943295);
$l15 = (F220::run($l4));
$l4 = (F219::run($l4));
$l12 = (namespace\__loadF64($l3 + 16));
goto B56;
B57:
$l12 = (namespace\__loadF64($l3 + 16));
$l4 = sqrt((($l9 * $l9) + ($l12 * $l12)));
$l19 = (int)(($l4 > (1.0E-9)));
$l15 = ($l19) ? (namespace\__fdiv($l9, $l4)) : (0.7071067811865475);
$l15 = (($l17 < 3)) ? $l15 : (-$l15);
$l4 = ($l19) ? (namespace\__fdiv($l12, $l4)) : (0.7071067811865475);
$t19 = $l18;
if ($t19 === 0) { goto B56; } elseif ($t19 === 1) { goto B80; } elseif ($t19 === 2) { goto B80; } elseif ($t19 === 3) { goto B56; } else { goto B80; }
B80:
$l4 = -$l4;
B56:
$l14 = (namespace\__loadF64($l3)) + ($l12 * (0.5));
$l16 = (($l9 * ((($l4 < (0.0))) ? (-$l4) : $l4)) + ($l12 * ((($l15 < (0.0))) ? (-$l15) : $l15))) * (0.5);
$l15 = $l15 * $l16;
$l12 = $l14 + $l15;
$l13 = $l14 - $l15;
$l14 = $l12 - $l13;
$l20 = $l10 + ($l9 * (0.5));
$l4 = $l4 * $l16;
$l15 = $l20 + $l4;
$l16 = $l20 - $l4;
B34:
namespace\__storeF64($l6 + 256, $l12);
namespace\__storeF64($l6 + 240, $l13);
namespace\__storeF64($l6 + 248, $l16);
namespace\__storeF64($l6 + 264, $l15);
$l20 = $l15 - $l16;
$l21 = (F907::run($l14, $l20));
$l17 = (namespace\__loadI328U($l5 + 64));
if ((($l11 === 0))) { goto B109; }
if (((((int)(($l21 > (1.0E-6)))) === 0))) { goto B109; }
if (($l17 & 1)) { goto B108; }
B109:
$t26 = namespace\__loadI32($l5);
F1455::run(($l6 + 128) & 0xFFFFFFFF, $t26, $l8, $l17, $l21);
goto B107;
B108:
namespace\__storeF64($l6 + 184, $l10);
namespace\__storeF64($l6 + 176, $l10);
$l4 = (namespace\__loadF64($l3));
namespace\__storeF64($l6 + 224, $l4);
namespace\__storeF64($l6 + 208, $l4);
$l15 = $l9 + $l10;
namespace\__storeF64($l6 + 200, $l15);
namespace\__storeF64($l6 + 192, $l15);
$t28 = namespace\__loadF64($l3 + 16);
$l4 = $l4 + $t28;
namespace\__storeF64($l6 + 232, $l4);
namespace\__storeF64($l6 + 216, $l4);
$l22 = ($l14 * $l14) + ($l20 * $l20);
$l15 = 1000000000.0;
$l12 = -1000000000.0;
$l11 = ($l6 + 176) & 0xFFFFFFFF;
$l17 = ($l6 + 208) & 0xFFFFFFFF;
$l23 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B140; }
$t30 = namespace\__loadF64($l17);
$t31 = namespace\__loadF64($l11);
$l4 = namespace\__fdiv((($l14 * ($t30 - $l13)) + ($l20 * ($t31 - $l16))), $l22);
$l12 = (($l4 > $l12)) ? $l4 : $l12;
$l15 = (($l4 < $l15)) ? $l4 : $l15;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
B140:
$l24 = -32.0;
$l4 = \floor($l15);
if ((($l4 < (-32.0)))) { goto B157; }
if ((($l4 != $l4))) { goto B157; }
$l24 = $l4;
if ((($l4 != (-32.0)))) { goto B157; }
$l24 = -32.0;
B157:
$l25 = 32.0;
$l4 = \ceil($l12);
if ((($l4 > (32.0)))) { goto B169; }
if ((($l4 != $l4))) { goto B169; }
$l25 = $l4;
if ((($l4 != (32.0)))) { goto B169; }
$l25 = 32.0;
B169:
$l12 = $l25 - $l24;
if (((((int)(($l12 > (1.0)))) === 0))) { goto B180; }
if (((((int)(($l12 <= (64.0)))) === 0))) { goto B180; }
if ((($l24 < (0.0)))) { goto B186; }
if (((((int)(($l25 > (1.0)))) === 0))) { goto B180; }
B186:
$t42 = namespace\__loadI32($l5);
F1455::run(($l6 + 152) & 0xFFFFFFFF, $t42, $l8, 0, $l21);
$l26 = (namespace\__loadI64($l6 + 160));
$l27 = namespace\__sat_u64($l12);
namespace\f20(($l6 + 32) & 0xFFFFFFFF, $l26, 0, $l27, 0);
if (((((int)(((namespace\__loadI64($l6 + 40)) === 0))) === 0))) { goto B198; }
$l23 = (namespace\__loadI64($l6 + 32));
$l8 = (\is_int($v64 = $l23 + 2) ? $v64 : namespace\__add64($l23, 2));
if (((($l8 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B202; }
namespace\f78(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l8, 0, 2375794663);
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI32($l6 + 132, 0);
namespace\__storeI64($l6 + 144, (namespace\__loadI64($l6 + 24)));
namespace\__storeI6432($l6 + 128, (namespace\__loadI64($l6 + 8)));
$l15 = -1.0;
$l18 = (namespace\__loadI32($l6 + 152));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l27))) { goto B222; }
$l22 = namespace\__u64tof($l8);
$l23 = $l26;
$l17 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B221; }
$l4 = namespace\__fdiv(((namespace\__loadF64($l17)) + $l22), $l12);
if (((((int)(($l15 < (0.99999)))) === 0))) { goto B234; }
if (((((int)(($l4 <= $l15))) === 0))) { goto B234; }
$l4 = $l15 + (1.0E-5);
if ((($l4 > (1.0)))) { goto B239; }
if ((($l4 != (1.0)))) { goto B234; }
B239:
$l4 = 1.0;
B234:
$l5 = (namespace\__loadI32((($l17 + 32) & 0xFFFFFFFF)));
$l11 = (namespace\f74(($l6 + 128) & 0xFFFFFFFF, 40, 2375794663));
namespace\__storeI64($l11 + 8, 0);
namespace\__storeF64($l11, $l4);
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI64($l11 + 24, 0);
namespace\__storeI328($l11 + 38, 0);
namespace\__storeI3216($l11 + 36, 0);
namespace\__storeI32($l11 + 32, $l5);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l17 = ($l17 + 40) & 0xFFFFFFFF;
$l15 = $l4;
continue 1;
}
B222:
if ((((namespace\__loadI64($l6 + 168)) === 0))) { goto B265; }
namespace\f85($l18);
B265:
namespace\__storeF64($l6 + 264, ($l20 * $l25) + $l16);
namespace\__storeF64($l6 + 256, ($l14 * $l25) + $l13);
namespace\__storeF64($l6 + 248, ($l20 * $l24) + $l16);
namespace\__storeF64($l6 + 240, ($l14 * $l24) + $l13);
goto B107;
B221:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B202:
namespace\f45(1187897331, 372);
namespace\__trap();
B198:
namespace\f45(1187897331, 373);
namespace\__trap();
B180:
$t62 = namespace\__loadI32($l5);
F1455::run(($l6 + 128) & 0xFFFFFFFF, $t62, $l8, 1, $l21);
B107:
$l23 = (namespace\__loadI64($l6 + 136));
if ((((1 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B290; }
if ((((namespace\__loadI64($l6 + 144)) === 0))) { goto B25; }
namespace\f85((namespace\__loadI6432U($l6 + 128)));
goto B25;
B290:
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l6 + 128));
$t69 = F895::run($l1, $l17, $l23, 0);
$l5 = (F896::run($l1, 2, 0, ($l6 + 240) & 0xFFFFFFFF, 4, $t69));
$l7 = (namespace\__loadI32($l2 + 128));
namespace\__storeI32((namespace\f74(($l2 + 120) & 0xFFFFFFFF, 4, 2375794663)), $l5);
namespace\__storeI328($l6 + 48, 0);
$l4 = (namespace\__loadF64($l3));
$t74 = namespace\__loadF64($l3 + 16);
F892::run(($l6 + 104) & 0xFFFFFFFF, $l1, $l2, $l17, $l23, 2, ($l6 + 240) & 0xFFFFFFFF, 4, $l4, $l10, $l4 + $t74, $l9 + $l10, ($l6 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 144)) === 0))) { goto B317; }
namespace\f85($l17);
B317:
namespace\__storeI6432($l0 + 33, 0);
namespace\__storeI32($l0 + 40, $l7);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l11, (namespace\__loadI64($l6 + 112)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l6 + 120)));
namespace\__storeI648((($l0 + 39) & 0xFFFFFFFF), 0);
namespace\__storeI6416((($l0 + 37) & 0xFFFFFFFF), 0);
$l7 = 1;
B25:
namespace\__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
