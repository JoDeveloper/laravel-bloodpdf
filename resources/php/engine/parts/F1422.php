<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1422 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$t0 = namespace\__loadI328U($l0 + 272);
$t1 = namespace\__loadI328U($l0 + 273);
$l8 = $t0 & ($t1 ^ 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B11; }
$l9 = (namespace\__loadI64((($l2 + 136) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l2 + 128) & 0xFFFFFFFF));
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t4) !== 0))) { goto B17; }
if ((((namespace\__loadI64((($l2 + 152) & 0xFFFFFFFF))) === 0))) { goto B16; }
B17:
$l10 = $l8 & 1;
if ((($l10 === 0))) { goto B27; }
$l11 = 0;
if (((namespace\__loadI328U((($l2 + 296) & 0xFFFFFFFF))))) { goto B32; }
$l11 = (namespace\__loadI32((($l2 + 284) & 0xFFFFFFFF)));
B32:
F1415::run($l0, $l1, $l11);
B27:
$l11 = (namespace\__loadI32((($l2 + 280) & 0xFFFFFFFF)));
F454::run($l1, 1220816, $l11);
namespace\f99($l1, 32);
$t13 = namespace\__loadF64((($l2 + 232) & 0xFFFFFFFF));
F722::run($l1, $t13);
namespace\f98($l1, 1094567, 4);
$l12 = (namespace\__loadF64((($l2 + 240) & 0xFFFFFFFF)));
$l13 = (int)(($l12 == (0.0)));
if (($l13)) { goto B48; }
F1454::run($l1, $l12);
namespace\f98($l1, 1095198, 4);
B48:
namespace\f98($l1, 1094015, 8);
$t16 = namespace\__loadF64((($l2 + 216) & 0xFFFFFFFF));
$t17 = namespace\__loadF64((($l2 + 224) & 0xFFFFFFFF));
$l12 = $l4 - $t17;
F451::run($l1, $t16, $l12, 1244592);
if ((($l7 === 0))) { goto B67; }
if ((($l11 < 14))) { goto B65; }
if ((($l11 < $l7))) { goto B66; }
goto B65;
B67:
if (((((F1416::run($l5, $l6, $l11)) & 1) === 0))) { goto B65; }
B66:
if ((((namespace\__loadI64((($l2 + 152) & 0xFFFFFFFF))) !== 0))) { goto B64; }
B65:
$l14 = (namespace\__loadF64((($l2 + 248) & 0xFFFFFFFF)));
if ((($l14 == (0.0)))) { goto B63; }
F722::run($l1, $l14);
namespace\f98($l1, 1094309, 4);
$l11 = 0;
F1467::run($l1, $l2, 0, 1);
namespace\f98($l1, 1094308, 5);
goto B62;
B64:
$l11 = 1;
F1467::run($l1, $l2, 1, 1);
goto B62;
B63:
$l11 = 0;
F1467::run($l1, $l2, 0, 1);
B62:
if (($l13)) { goto B102; }
namespace\f98($l1, 1095197, 5);
B102:
if ((($l11 === 0))) { goto B107; }
if ((((namespace\__loadI328U((($l2 + 300) & 0xFFFFFFFF))) !== 1))) { goto B107; }
F1468::run($l1, $l2, $l12);
B107:
if ((($l10 === 0))) { goto B16; }
namespace\f98($l1, 1095304, 4);
B16:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 312) & 0xFFFFFFFF;
continue 1;
}
B11:
}
}
