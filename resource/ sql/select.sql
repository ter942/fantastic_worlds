SELECT `movies`.MovieBlurb, `movies`.MovieImg, `movies`.MovieCast, `movies`.MovieDirector, `movies`.MovieLength, `movies`.MoviePrice, `ratings`.RatingCode, `movies`.MovieTitle, `aspects`.AspectRatio, `presentations`.presentationName, `formats`.FormatRatio, `regions`.RegionCode, `encodings`.EncodingAbbr, `audio`.AudioChannels, `distributors`.StudioName
FROM `movies` 
INNER JOIN ratings ON movies.RatingID = ratings.RatingID
INNER JOIN regions ON movies.RegionID = regions.RegionID
INNER JOIN aspects ON movies.AspectID = aspects.AspectID
INNER JOIN presentations ON movies.presentationID = presentations.presentationID
INNER JOIN formats ON movies.FormatID = formats.FormatID
INNER JOIN encodings ON movies.EncodingID = encodings.EncodingID
INNER JOIN audio ON movies.AudioID = audio.AudioID
INNER JOIN distributors ON movies.DistributorID = distributors.StudioID

WHERE MovieID = 00002
