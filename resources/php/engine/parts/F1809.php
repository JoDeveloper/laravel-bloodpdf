<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1809 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
if (($addr = $l0 + 3098) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
if (($l1)) { goto B3; }
if (($addr = $l0 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
$l1 = (($l1 === 3)) ? 4 : $l1;
goto B2;
B3:
$l1 = ((namespace\__shru64(1131406071955460, ((($l1 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
B2:
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
return (F1014::run($l1, $t3));
}
}
