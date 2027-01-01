<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2240 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l5 = ($l0 + 688) & 0xFFFFFFFF;
$t0 = __loadI64($l0 + 832);
F2238::run($l5, $t0, ($l0 + 712) & 0xFFFFFFFF, $l1);
$l0 = $l4 & 1;
F98::run($l5, ($l0) ? 1092290 : 1092323, ($l0) ? 32 : 11);
F666::run($l5, $l3);
F98::run($l5, 1094038, 11);
F214::run($l5, $l2, $l3);
F98::run($l5, 1094063, 18);
}
}
