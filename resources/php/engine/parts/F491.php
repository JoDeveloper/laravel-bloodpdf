<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F491 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI32((($l0 + 88) & 0xFFFFFFFF));
F110::run($l2, $t0, ($l1 + 2000) & 0xFFFFFFFF);
$t1 = F514::run($l0, $l1, 0, 1);
$t2 = namespace\__loadF64($l2 + 24);
$l3 = $t1 + $t2;
$l4 = (namespace\__loadI64($l0 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ((namespace\__mul32((($l5 & 0xFFFFFFFF)), 104)) + 103) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l5))) { goto B24; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI32($l0 + 32));
$l8 = ($l7 + $l6) & 0xFFFFFFFF;
$l9 = ($l6 + 104) & 0xFFFFFFFF;
$l6 = $l9;
if (((((namespace\__loadI328U($l8)) & 16) === 0))) { continue 1; }
break;
}
$l10 = (F514::run(((($l7 + $l9) & 0xFFFFFFFF) + 4294967089) & 0xFFFFFFFF, $l1, 1, 0));
if ((($l3 > $l10))) { continue 1; }
if ((($l10 != $l10))) { continue 1; }
$l3 = (($l3 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l10;
continue 1;
B24:
break;
}
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
