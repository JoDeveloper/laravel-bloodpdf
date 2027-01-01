<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1295 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
F1034::run(($l7 + 456) & 0xFFFFFFFF, $l8);
$l9 = 1;
if (((($l6 & 1) === 0))) { goto B20; }
$l10 = (namespace\__loadI64($l3 + 136));
$t2 = namespace\__loadI64($l3 + 128);
$l11 = (int)(($l10 < -6917529027641081856));
if ((namespace\__ltu64((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t2), 3))) { goto B23; }
$t4 = namespace\__loadI32($l8);
$l11 = ($l11) ? $l8 : $t4;
if ((((namespace\__loadI328U($l11)) !== 226))) { goto B23; }
$l9 = 1;
if ((((namespace\__loadI328U((($l11 + 1) & 0xFFFFFFFF))) !== 128))) { goto B23; }
$t10 = ((namespace\__loadI328U((($l11 + 2) & 0xFFFFFFFF))) + 4294967123) & 0xFFFFFFFF;
if ($t10 === 0) { goto B39; } elseif ($t10 === 1) { goto B20; } else { goto B23; }
B39:
$l9 = 0;
goto B20;
B23:
$l9 = (F1277::run($l8));
B20:
$l12 = (namespace\__loadI32($l7 + 456));
$l13 = (namespace\__loadI64($l7 + 464));
$l14 = (($l13 === 0)) ? 1299392 : $l12;
$l15 = $l4 + (0.01);
$l16 = $l9 & 1;
$l17 = $l13;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = $l10;
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B64; }
$l10 = namespace\__add64(((\is_int($v64 = $l17 - $l18) ? $v64 : namespace\__sub64($l17, $l18))), 1);
if ((($l10 === 0))) { goto B63; }
$l10 = namespace\__add64(((($l10 >> 1) & 9223372036854775807)), $l18);
if ((($l16 === 0))) { goto B73; }
F2390::run($l7, $l14, $l13, $l10);
$l19 = (namespace\__loadI64($l7 + 16));
$l20 = (namespace\__loadI64($l7 + 8));
$l8 = (namespace\__loadI32($l7 + 4));
$l11 = (namespace\__loadI32($l7));
goto B72;
B73:
F2391::run(($l7 + 24) & 0xFFFFFFFF, $l14, $l13, $l10);
$l19 = (namespace\__loadI64($l7 + 40));
$l20 = (namespace\__loadI64($l7 + 32));
$l8 = (namespace\__loadI32($l7 + 28));
$l11 = (namespace\__loadI32($l7 + 24));
B72:
namespace\__storeI32($l7 + 432, $l11);
namespace\__storeI32($l7 + 436, $l8);
namespace\__storeI64($l7 + 440, $l20);
namespace\__storeI64($l7 + 448, $l19);
$t25 = namespace\__loadI32($l3 + 280);
$t26 = namespace\__loadF64($l3 + 232);
$t27 = namespace\__loadF64($l3 + 240);
$l4 = (F1342::run($l2, $t25, ($l7 + 432) & 0xFFFFFFFF, $t26, $t27, 0, $l5));
if ((((namespace\__loadI64($l7 + 448)) < 1))) { goto B106; }
namespace\f64(($l7 + 432) & 0xFFFFFFFF);
B106:
if ((($l4 <= $l15))) { continue 1; }
$l17 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B62; }
namespace\f45(1609092349, 67);
namespace\__trap();
B64:
if ((($l18 !== 0))) { goto B120; }
$l3 = 0;
if ((((namespace\__loadI64($l7 + 472)) === 0))) { goto B59; }
namespace\f85($l12);
goto B59;
B120:
if (((($l9 & 1) === 0))) { goto B132; }
F2390::run(($l7 + 48) & 0xFFFFFFFF, $l14, $l13, $l18);
$l10 = (namespace\__loadI64($l7 + 64));
$l18 = (namespace\__loadI64($l7 + 56));
$l8 = (namespace\__loadI32($l7 + 52));
$l11 = (namespace\__loadI32($l7 + 48));
if (((((int)(((namespace\__loadI64($l7 + 472)) === 0))) === 0))) { goto B131; }
goto B130;
B132:
F2391::run(($l7 + 72) & 0xFFFFFFFF, $l14, $l13, $l18);
$l10 = (namespace\__loadI64($l7 + 88));
$l18 = (namespace\__loadI64($l7 + 80));
$l8 = (namespace\__loadI32($l7 + 76));
$l11 = (namespace\__loadI32($l7 + 72));
if ((((namespace\__loadI64($l7 + 472)) === 0))) { goto B130; }
B131:
namespace\f85($l12);
B130:
namespace\__storeI32($l7 + 408, $l11);
namespace\__storeI32($l7 + 412, $l8);
namespace\__storeI64($l7 + 416, $l18);
namespace\__storeI64($l7 + 424, $l10);
$t49 = namespace\__loadI32($l3 + 280);
$t50 = namespace\__loadF64($l3 + 232);
$l4 = (namespace\__loadF64($l3 + 216));
$t52 = namespace\__loadF64($l3 + 224);
$t53 = namespace\__loadF64($l3 + 240);
$t54 = namespace\__loadF64($l3 + 248);
F1318::run(($l7 + 96) & 0xFFFFFFFF, $l2, $t49, ($l7 + 408) & 0xFFFFFFFF, $t50, ($l3 + 293) & 0xFFFFFFFF, $l4, $t52, $t53, $t54, 0, $l5);
if ((($l10 < 1))) { goto B176; }
namespace\f64(($l7 + 408) & 0xFFFFFFFF);
B176:
namespace\__storeI328($l7 + 393, (namespace\__loadI328U($l3 + 297)));
$l15 = (namespace\__loadF64($l7 + 352));
if (((($l6 & 1) === 0))) { goto B186; }
$t59 = namespace\__loadF64($l3 + 256);
$l4 = ($l4 + $t59) - $l15;
namespace\__storeF64($l7 + 312, $l4);
goto B185;
B186:
$l4 = $l4 + $l15;
B185:
$l11 = ($l1 + 2776) & 0xFFFFFFFF;
$l8 = (F125::run($l11, ($l7 + 96) & 0xFFFFFFFF));
F126::run(($l7 + 96) & 0xFFFFFFFF);
$t61 = namespace\__loadI32($l3 + 284);
F106::run($l11, $l8, $t61);
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeI32($l0 + 8, $l8);
$l3 = 1;
goto B59;
B63:
namespace\f45(1609092349, 26);
namespace\__trap();
B62:
$l10 = $l18;
continue 1;
}
B59:
namespace\__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 480) & 0xFFFFFFFF;
}
}
