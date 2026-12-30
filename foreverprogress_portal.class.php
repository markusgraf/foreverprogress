<?php
/*	Project:			EQdkp-Plus
 *	Package:			WoW Forever Progress Module - Portal
 *
 *	Based on the Classic Progress Module
 *	Copyright (C) 2019 Motrish (https://www.therisingphoenix.eu)
 *	Modified for WoW Forever by MG
 *
 */

if ( !defined('EQDKP_INC') ){
	header('HTTP/1.0 404 Not Found');exit;
}

class foreverprogress_portal extends portal_generic {

	protected static $path		= 'foreverprogress';
	protected static $data		= array(
		'name'			=> 'WoW Forever Progress',
		'version'		=> '1.0.0',
		'author'		=> 'Motrish / modified by MG',
		'icon'			=> 'fa-code',
		'description'	=> 'Shows the current WoW Forever raid progress',
		'multiple'		=> false,
		'lang_prefix'	=> 'foreverprogress_'
	);

	protected static $positions = array('left1', 'left2', 'right');

	protected static $install	= array(
		'autoenable'		=> '0',
		'defaultposition'	=> 'left',
		'defaultnumber'		=> '8',
	);

	protected static $apiLevel = 20;

	/*
	 * To add a raid: add a line here, a name ("foreverprogress_f_<key>") to
	 * both language files and a picture media/images/<key>.jpg
	 *
	 * bosses: number of bosses needed for a clear
	 * hidden: true if there is an additional hidden boss
	 */
	protected static $raids = array(
		'barrow_deeps'	=> array('bosses' => 8,		'hidden' => true),	// 10 players, hidden boss: Umbrinoth
		'hyjal_summit'	=> array('bosses' => 13,	'hidden' => false),	// 20 players
		'onyxias_lair'	=> array('bosses' => 1,		'hidden' => false),	// 40 players
	);

	public function get_settings($state){
		$settings = array();
		foreach(self::$raids as $key => $raid){
			$options = array();
			for($i = 0; $i < $raid['bosses']; $i++){
				$options['kills_'.$i] = $i.'/'.$raid['bosses'];
			}
			$options['clear'] = $this->user->lang('foreverprogress_clear');
			if($raid['hidden']){
				$options['clear_hidden'] = $this->user->lang('foreverprogress_clear_hidden_option');
			}

			$settings[$key] = array(
				'type'		=> 'dropdown',
				'options'	=> $options,
			);
		}
		return $settings;
	}

	public function output() {
		$imagepath = $this->server_path.'portal/foreverprogress/media/images/';

		$out = "<table style='width:100%;min-width:280px;'>";
		foreach(self::$raids as $key => $raid){
			$status = (string)$this->config($key);

			if($status === 'clear' || $status === 'clear_hidden'){
				$color	= 'lime';
				$text	= $this->user->lang('foreverprogress_'.$status);
			} else {
				// not configured yet = 0 kills
				$kills	= (int)str_replace('kills_', '', $status);
				$color	= ($kills > 0) ? 'yellow' : 'red';
				$text	= $kills.'/'.$raid['bosses'];
			}

			$out .= "<tr style='border-bottom:1px solid grey;background:url(".$imagepath.$key.".jpg) center;background-size:cover;'>
				<td style='text-shadow:1px 1px 5px black;line-height:30px;color:white;'>".$this->user->lang('foreverprogress_f_'.$key)."</td>
				<td style='text-shadow:1px 1px 5px black;line-height:30px;text-align:center;color:".$color.";'>".$text."</td>
			</tr>";
		}
		$out .= "</table>";
		return $out;
	}
}
?>
