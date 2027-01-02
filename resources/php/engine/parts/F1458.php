<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1458 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l3 + 120) & 0xFFFFFFFF;
F1067::run(($l8 + 456) & 0xFFFFFFFF, $l9);
$l10 = 1;
$l11 = $l7 & 1;
if ((($l11 === 0))) { goto B24; }
$l12 = (namespace\__loadI64($l3 + 136));
$t2 = namespace\__loadI64($l3 + 128);
$l13 = (int)(($l12 < -6917529027641081856));
if ((namespace\__ltu64((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t2), 3))) { goto B28; }
$t4 = namespace\__loadI32($l9);
$l13 = ($l13) ? $l9 : $t4;
if ((((namespace\__loadI328U($l13)) !== 226))) { goto B28; }
$l10 = 1;
if ((((namespace\__loadI328U((($l13 + 1) & 0xFFFFFFFF))) !== 128))) { goto B28; }
$t10 = ((namespace\__loadI328U((($l13 + 2) & 0xFFFFFFFF))) + 4294967123) & 0xFFFFFFFF;
if ($t10 === 0) { goto B44; } elseif ($t10 === 1) { goto B24; } else { goto B28; }
B44:
$l10 = 0;
goto B24;
B28:
$l10 = (F1440::run($l9));
B24:
$l14 = (namespace\__loadI32($l8 + 456));
$l15 = (namespace\__loadI64($l8 + 464));
$l16 = (($l15 === 0)) ? 1299584 : $l14;
$l17 = $l4 + (0.01);
$l18 = $l10 & 1;
$l19 = $l15;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l20;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B70; }
$l12 = namespace\__add64(((\is_int($v64 = $l19 - $l21) ? $v64 : namespace\__sub64($l19, $l21))), 1);
if ((($l12 === 0))) { goto B69; }
$l20 = namespace\__add64(((($l12 >> 1) & 9223372036854775807)), $l21);
if ((($l18 === 0))) { goto B79; }
F2474::run($l8, $l16, $l15, $l20);
$l12 = (namespace\__loadI64($l8 + 16));
$l22 = (namespace\__loadI64($l8 + 8));
$l9 = (namespace\__loadI32($l8 + 4));
$l13 = (namespace\__loadI32($l8));
goto B78;
B79:
F2475::run(($l8 + 24) & 0xFFFFFFFF, $l16, $l15, $l20);
$l12 = (namespace\__loadI64($l8 + 40));
$l22 = (namespace\__loadI64($l8 + 32));
$l9 = (namespace\__loadI32($l8 + 28));
$l13 = (namespace\__loadI32($l8 + 24));
B78:
namespace\__storeI32($l8 + 432, $l13);
namespace\__storeI32($l8 + 436, $l9);
namespace\__storeI64($l8 + 440, $l22);
namespace\__storeI64($l8 + 448, $l12);
if (($l11)) { goto B109; }
if (((($l20 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B108; }
B109:
$l23 = (namespace\__loadF64($l3 + 232));
$l9 = (namespace\__loadI32($l3 + 280));
$l24 = 0.0;
goto B107;
B108:
$l12 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
if (((($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B68; }
$l9 = (namespace\__loadI32($l3 + 280));
$t31 = namespace\__loadI32((($l14 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t32 = namespace\__loadI32((($l14 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = (namespace\__loadF64($l3 + 232));
$l24 = (F91::run($l2, $l9, $t31, $t32, $l23, 0, $l6));
B107:
$l4 = 0.0;
$t35 = namespace\__loadF64($l3 + 240);
$l23 = (F1334::run($l2, $l9, ($l8 + 432) & 0xFFFFFFFF, $l23, $t35, 0, $l6));
$l25 = (namespace\__loadI64($l8 + 448));
if ((($l5 == (0.0)))) { goto B140; }
$t39 = namespace\__loadI64($l8 + 440);
$l9 = (int)(($l25 < -6917529027641081856));
$l12 = ($l9) ? (((($l25 >> 56) & 255)) & 31) : $t39;
$t40 = namespace\__loadI32($l8 + 432);
$l9 = ($l9) ? (($l8 + 432) & 0xFFFFFFFF) : $t40;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B149; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$t42 = namespace\__loadI328U($l9);
$l22 = namespace\__add64($l22, (((int)(($t42 === 32)))));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
B149:
$l4 = $l5 * (namespace\__u64tof($l22));
B140:
if ((($l25 < 1))) { goto B163; }
namespace\f64(($l8 + 432) & 0xFFFFFFFF);
B163:
if (((($l24 + ($l23 + $l4)) <= $l17))) { continue 1; }
$l19 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B67; }
namespace\f45(1609092349, 99);
namespace\__trap();
B70:
if ((($l21 !== 0))) { goto B176; }
$l9 = 0;
if ((((namespace\__loadI64($l8 + 472)) === 0))) { goto B64; }
namespace\f80($l14);
goto B64;
B176:
if (((($l10 & 1) === 0))) { goto B187; }
F2474::run(($l8 + 48) & 0xFFFFFFFF, $l16, $l15, $l21);
$l12 = (namespace\__loadI64($l8 + 64));
$l22 = (namespace\__loadI64($l8 + 56));
$l9 = (namespace\__loadI32($l8 + 52));
$l13 = (namespace\__loadI32($l8 + 48));
goto B186;
B187:
F2475::run(($l8 + 72) & 0xFFFFFFFF, $l16, $l15, $l21);
$l12 = (namespace\__loadI64($l8 + 88));
$l22 = (namespace\__loadI64($l8 + 80));
$l9 = (namespace\__loadI32($l8 + 76));
$l13 = (namespace\__loadI32($l8 + 72));
B186:
namespace\__storeI32($l8 + 408, $l13);
namespace\__storeI32($l8 + 412, $l9);
namespace\__storeI64($l8 + 416, $l22);
namespace\__storeI64($l8 + 424, $l12);
$l9 = (namespace\__loadI32($l3 + 280));
$l24 = (namespace\__loadF64($l3 + 232));
$l4 = (namespace\__loadF64($l3 + 216));
$t61 = namespace\__loadF64($l3 + 224);
$t62 = namespace\__loadF64($l3 + 240);
F1307::run(($l8 + 96) & 0xFFFFFFFF, $l2, $l9, ($l8 + 408) & 0xFFFFFFFF, $l24, ($l3 + 293) & 0xFFFFFFFF, $l4, $t61, $t62, $l5, 0, $l6);
if ((($l12 < 1))) { goto B224; }
namespace\f64(($l8 + 408) & 0xFFFFFFFF);
B224:
namespace\__storeI328($l8 + 393, (namespace\__loadI328U($l3 + 297)));
$l23 = (namespace\__loadF64($l8 + 352));
if (($l7 & 1)) { goto B236; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B235; }
$l13 = ($l14 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l13));
$l13 = (namespace\__loadI32((($l13 + 4294967292) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l8 + 472)) === 0))) { goto B246; }
namespace\f80($l14);
B246:
$l24 = (F91::run($l2, $l9, $l13, $l16, $l24, 0, $l6));
goto B234;
B236:
if ((((namespace\__loadI64($l8 + 472)) === 0))) { goto B256; }
namespace\f80($l14);
B256:
$t75 = namespace\__loadF64($l3 + 256);
$l4 = ($l4 + $t75) - $l23;
namespace\__storeF64($l8 + 312, $l4);
goto B233;
B235:
$l24 = 0.0;
if ((((namespace\__loadI64($l8 + 472)) === 0))) { goto B234; }
namespace\f80($l14);
B234:
$l23 = ($l4 + $l23) + $l24;
if ((($l4 > $l23))) { goto B233; }
if ((($l23 != $l23))) { goto B233; }
if ((($l4 == $l23))) { goto B278; }
$l4 = $l23;
goto B233;
B278:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B233:
$l13 = ($l1 + 2776) & 0xFFFFFFFF;
$l9 = (F119::run($l13, ($l8 + 96) & 0xFFFFFFFF));
F120::run(($l8 + 96) & 0xFFFFFFFF);
$t82 = namespace\__loadI32($l3 + 284);
F102::run($l13, $l9, $t82);
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeI32($l0 + 8, $l9);
$l9 = 1;
goto B64;
B69:
namespace\f45(1609092349, 26);
namespace\__trap();
B68:
namespace\f45(1609092349, 58);
namespace\__trap();
B67:
$l20 = $l21;
continue 1;
}
B64:
namespace\__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l8 + 480) & 0xFFFFFFFF;
}
}
