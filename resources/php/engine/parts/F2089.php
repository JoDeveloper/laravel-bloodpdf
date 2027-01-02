<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2089 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
$l13 = ($l12) ? (((($l11 >> 56) & 255)) & 31) : $t1;
$l14 = ($l13 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l3);
$l15 = ($l12) ? $l3 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B20; }
$l12 = (namespace\__loadI32($l1));
F906::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l12);
$l16 = (namespace\__loadI64($l10 + 64));
namespace\__storeI64($l10 + 112, $l16);
namespace\__storeI64($l10 + 104, (namespace\__loadI64($l10 + 56)));
namespace\__storeI64($l10 + 96, (namespace\__loadI64($l10 + 48)));
F1910::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 76, 0);
$l11 = (namespace\__loadI64($l10 + 40));
namespace\__storeI64($l10 + 88, $l11);
$l17 = (namespace\__loadI64($l10 + 32));
namespace\__storeI64($l10 + 80, $l17);
$l18 = (namespace\__loadI32($l10 + 24));
namespace\__storeI32($l10 + 72, $l18);
if ((($l16 < 1))) { goto B46; }
namespace\f64(($l10 + 96) & 0xFFFFFFFF);
B46:
$l19 = (int)(($l11 < -6917529027641081856));
$l16 = ($l19) ? (((($l11 >> 56) & 255)) & 31) : $l17;
$l3 = (int)(($l16 === $l13));
if ((($l16 !== $l13))) { goto B54; }
if ((($l13 === 0))) { goto B54; }
$l3 = (int)(((namespace\f21(($l19) ? (($l10 + 72) & 0xFFFFFFFF) : $l18, $l15, $l14)) === 0));
B54:
if ((($l11 < 1))) { goto B62; }
namespace\f64(($l10 + 72) & 0xFFFFFFFF);
B62:
if ((($l3 === 0))) { goto B68; }
F1917::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l12, $l4);
if (((namespace\__loadI328U($l10 + 120)))) { goto B67; }
B68:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
B67:
break;
}
namespace\__storeI64($l10 + 168, (namespace\__loadI64($l10 + 144)));
namespace\__storeI64($l10 + 160, (namespace\__loadI64($l10 + 136)));
namespace\__storeI64($l10 + 152, (namespace\__loadI64($l10 + 128)));
if (($l5 & 1)) { goto B19; }
$l8 = (F2081::run(($l10 + 152) & 0xFFFFFFFF, $l8));
if ((((namespace\__loadI64($l10 + 168)) > 0))) { goto B18; }
goto B17;
B20:
$l8 = ($l5 & 1) ? $l7 : $l8;
goto B17;
B19:
$t26 = namespace\__loadF64($l0 + 264);
F2097::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF, $l6, $l9, $t26);
$l11 = (namespace\__loadI64($l10 + 16));
$l2 = (namespace\__loadI64($l10 + 8));
if ((((namespace\__loadI64($l10 + 168)) < 1))) { goto B106; }
namespace\f64(($l10 + 152) & 0xFFFFFFFF);
B106:
$l8 = (($l2 === 0)) ? $l7 : (\unpack('e', \pack('q', $l11))[1]);
goto B17;
B18:
namespace\f64(($l10 + 152) & 0xFFFFFFFF);
B17:
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
return $l8;
}
}
