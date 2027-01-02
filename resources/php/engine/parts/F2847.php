<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2847 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 360) & 0xFFFFFFFF, 0, 344);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 352);
$l5 = 1;
namespace\__storeI64($l4 + 352, 1);
if ((($l2 < 1))) { goto B18; }
$t1 = namespace\__loadI32($l0);
$t2 = namespace\__loadI64($l0 + 8);
$l1 = (F2849::run($t1, $t2, $l1, $l2));
goto B17;
B18:
if ((($l2 > -1))) { goto B17; }
$l5 = (F2849::run(($l4 + 352) & 0xFFFFFFFF, 44, 1, (\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2))));
B17:
$l6 = (($l3 == (INF))) ? 9218868437227405311 : (\unpack('q', \pack('e', $l3))[1]);
$l7 = (namespace\__loadI64($l0 + 8));
$l8 = (namespace\__loadI32($l0));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l6 & 4503599627370495;
$t8 = $l9;
$t9 = $l9 | 4503599627370496;
$l9 = (($l6 >> 52) & 4095);
$l0 = (int)(($l9 === 0));
$l10 = ($l0) ? $t8 : $t9;
$l11 = $l10 << (1 & 63);
$t10 = F2850::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, $l11 | 1);
$l9 = ($l0) ? -1074 : ((\is_int($v64 = $l9 + -1075) ? $v64 : namespace\__add64($l9, -1075)));
$l12 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l0 = namespace\__s8_32((F2851::run($l8, $l7, $l1, $l2, $l4, $t10, $l12)) & 255);
if ((($l6 === 0))) { goto B56; }
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > namespace\__s32(4294967295)))) { goto B56; }
if ((($l10 !== 4503599627370496))) { goto B61; }
if ((($l9 > -1074))) { goto B55; }
B61:
$t16 = F2850::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1)));
$l0 = (F2851::run($l8, $l7, $l1, $l2, $l4, $t16, $l12));
goto B54;
B56:
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(1)))) { goto B72; }
if ((($l6 === 9218868437227405311))) { goto B53; }
$l9 = 1;
goto B51;
B72:
if (($l0)) { goto B52; }
$l6 = namespace\__add64(($l6 & 1), $l6);
goto B52;
B55:
$t21 = F2850::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, 18014398509481983);
$l0 = (F2851::run($l8, $l7, $l1, $l2, $l4, $t21, (\is_int($v64 = $l9 + -2) ? $v64 : namespace\__add64($l9, -2))));
B54:
if (((namespace\__s32((namespace\__s8_32($l0 & 255))) >= namespace\__s32(0)))) { goto B89; }
$l9 = -1;
goto B51;
B89:
$l6 = ($l0 & 255) ? $l6 : ($l6 & -2);
goto B52;
B53:
$l6 = 9218868437227405312;
B52:
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
$s0 = \unpack('e', \pack('q', $l6))[1];
return $s0;
B51:
$l6 = (\is_int($v64 = $l6 + $l9) ? $v64 : namespace\__add64($l6, $l9));
continue 1;
}
return $s0;
}
}
