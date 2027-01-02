<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F548 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (((namespace\__loadI328U((($l0 + 3051) & 0xFFFFFFFF))))) { goto B6; }
if (((namespace\__loadI328U($l0 + 600)))) { goto B6; }
if (((namespace\__loadI328U($l0 + 176)))) { goto B6; }
if (((namespace\__loadI328U($l0 + 1016)))) { goto B6; }
$l1 = (namespace\__loadI64((($l0 + 2544) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l0 + 2536) & 0xFFFFFFFF));
if (((((int)((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t9) === 0))) === 0))) { goto B6; }
$t11 = namespace\__loadI64($l0 + 2560);
$l1 = (\is_int($v64 = $t11 + 1) ? $v64 : namespace\__add64($t11, 1));
$l2 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B29; }
$s0 = 0;
return $s0;
B29:
$l3 = ((namespace\__loadI32($l0 + 2552)) + $l2) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64((($l3 + 184) & 0xFFFFFFFF)));
$t15 = namespace\__loadI64((($l3 + 176) & 0xFFFFFFFF));
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t15) !== 0))) { goto B6; }
if (((namespace\__loadI328U((($l3 + 4294967216) & 0xFFFFFFFF))))) { goto B6; }
if (((namespace\__loadI328U((($l3 + 4294967056) & 0xFFFFFFFF))))) { goto B6; }
$l2 = ($l2 + 440) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) === 0))) { continue 1; }
break;
}
B6:
return 1;
}
}
