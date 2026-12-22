# System fields (uid, pid, hidden, language, workspace, ...) are added by TYPO3 from the TCA.

CREATE TABLE tx_soho_domain_model_normal (
	starttimenormaldate int(11) DEFAULT '0' NOT NULL,
	endtimenormaldate int(11) DEFAULT '0' NOT NULL,
	name varchar(255) DEFAULT '' NOT NULL,
	text text,
	sunamf int(11) DEFAULT '0' NOT NULL,
	sunamt int(11) DEFAULT '0' NOT NULL,
	sunpmf int(11) DEFAULT '0' NOT NULL,
	sunpmt int(11) DEFAULT '0' NOT NULL,
	monamf int(11) DEFAULT '0' NOT NULL,
	monamt int(11) DEFAULT '0' NOT NULL,
	monpmf int(11) DEFAULT '0' NOT NULL,
	monpmt int(11) DEFAULT '0' NOT NULL,
	tueamf int(11) DEFAULT '0' NOT NULL,
	tueamt int(11) DEFAULT '0' NOT NULL,
	tuepmf int(11) DEFAULT '0' NOT NULL,
	tuepmt int(11) DEFAULT '0' NOT NULL,
	wedamf int(11) DEFAULT '0' NOT NULL,
	wedamt int(11) DEFAULT '0' NOT NULL,
	wedpmf int(11) DEFAULT '0' NOT NULL,
	wedpmt int(11) DEFAULT '0' NOT NULL,
	thuamf int(11) DEFAULT '0' NOT NULL,
	thuamt int(11) DEFAULT '0' NOT NULL,
	thupmf int(11) DEFAULT '0' NOT NULL,
	thupmt int(11) DEFAULT '0' NOT NULL,
	friamf int(11) DEFAULT '0' NOT NULL,
	friamt int(11) DEFAULT '0' NOT NULL,
	fripmf int(11) DEFAULT '0' NOT NULL,
	fripmt int(11) DEFAULT '0' NOT NULL,
	satamf int(11) DEFAULT '0' NOT NULL,
	satamt int(11) DEFAULT '0' NOT NULL,
	satpmf int(11) DEFAULT '0' NOT NULL,
	satpmt int(11) DEFAULT '0' NOT NULL,
	alttext text,
	notes text,

	KEY soho_period (pid,endtimenormaldate)
);

CREATE TABLE tx_soho_domain_model_closed (
	starttimecloseddate int(11) DEFAULT '0' NOT NULL,
	endtimecloseddate int(11) DEFAULT '0' NOT NULL,
	name varchar(255) DEFAULT '' NOT NULL,
	text text,
	notes text,

	KEY soho_period (pid,endtimecloseddate)
);

CREATE TABLE tx_soho_domain_model_exceptions (
	starttimeexceptionsdate int(11) DEFAULT '0' NOT NULL,
	endtimeexceptionsdate int(11) DEFAULT '0' NOT NULL,
	name varchar(255) DEFAULT '' NOT NULL,
	text text,
	pagelink int(11) DEFAULT '0' NOT NULL,
	newsuid int(11) DEFAULT '0' NOT NULL,
	amf int(11) DEFAULT '0' NOT NULL,
	amt int(11) DEFAULT '0' NOT NULL,
	pmf int(11) DEFAULT '0' NOT NULL,
	pmt int(11) DEFAULT '0' NOT NULL,
	notes text,

	KEY soho_period (pid,endtimeexceptionsdate)
);

CREATE TABLE tx_soho_domain_model_holiday (
	starttimeholidaydate int(11) DEFAULT '0' NOT NULL,
	endtimeholidaydate int(11) DEFAULT '0' NOT NULL,
	name varchar(255) DEFAULT '' NOT NULL,
	text text,

	KEY soho_period (pid,endtimeholidaydate)
);
