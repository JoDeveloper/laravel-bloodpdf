<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2417 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = (namespace\f268(16, 4, 3695911597));
$l4 = ($l3 & 0xFFFFFFFF);
$l5 = $l2;
$l6 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B19; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l7 === 0))) { goto B24; }
if ((($l7 >= 16))) { goto B18; }
$l7 = ($l4 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B17; }
namespace\__storeI32($l7, $l8);
B24:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B19:
$l9 = (namespace\f268(16, 4, 3695911597));
$l10 = ($l9 & 0xFFFFFFFF);
$l7 = ($l10 + 4) & 0xFFFFFFFF;
$l6 = 0;
$l5 = 15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B56; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l6 + $t9) & 0xFFFFFFFF;
if ((($l8 >= $l6))) { goto B55; }
namespace\f45(1847955798, 38);
namespace\__trap();
B56:
namespace\f85($l3 & 4294967295);
if (((((int)(($l2 === 0))) === 0))) { goto B52; }
$l11 = 0;
goto B51;
B55:
$l6 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
namespace\__storeI32($l7, $l6);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B52:
$l11 = ((namespace\f268($l2, 2, 3695911597)) & 0xFFFFFFFF);
B51:
$l5 = $l2;
$l6 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B16; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l4 === 0))) { goto B90; }
if ((($l4 >= 16))) { goto B15; }
$l8 = ($l10 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l12 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B14; }
namespace\__storeI32($l8, $l12);
if ((($l7 >= 65536))) { goto B13; }
$t20 = namespace\__loadI328U(((($l7 & 255) + 1238403) & 0xFFFFFFFF));
$t21 = namespace\__loadI328U(((($l7 >> (8 & 31)) + 1238403) & 0xFFFFFFFF));
namespace\__storeI3216($l6, ((($t20 << (8 & 31)) & 0xFFFFFFFF) | $t21) >> (((16 - $l4) & 0xFFFFFFFF) & 31));
B90:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 2) & 0xFFFFFFFF;
continue 1;
}
B18:
namespace\f48(1847955798, 19);
namespace\__trap();
B17:
namespace\f45(1847955798, 18);
namespace\__trap();
B16:
namespace\f85($l9 & 4294967295);
namespace\__store24($l0, $l2, $l2, $l11);
return;
B15:
namespace\f48(1847955798, 71);
namespace\__trap();
B14:
namespace\f45(1847955798, 81);
namespace\__trap();
B13:
namespace\f48(1847955798, 94);
namespace\__trap();
}
}
